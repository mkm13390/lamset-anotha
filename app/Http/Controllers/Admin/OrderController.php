<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\ProductVariantStock;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::query()
            ->with(['user', 'items'])
            ->latest()
            ->get();

        $counts = [
            'all' => $orders->count(),
            'pending' => $orders->where('status', 'pending')->count(),
            'processing' => $orders->where('status', 'processing')->count(),
            'shipped' => $orders->where('status', 'shipped')->count(),
            'delivered' => $orders->where('status', 'delivered')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'counts'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,processing,shipped,delivered,cancelled',
            ],
        ]);

        $oldStatus = $order->status;

        DB::transaction(function () use ($validated, $order) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $validated['status'];
            $wasCancelled = $lockedOrder->status === 'cancelled';

            // A shipped/delivered order must go through the returns workflow,
            // not cancellation, otherwise stock could be added while the item
            // is still with the customer or carrier.
            if (
                $newStatus === 'cancelled'
                && in_array($lockedOrder->status, ['shipped', 'delivered'], true)
            ) {
                throw ValidationException::withMessages([
                    'status' => 'لا يمكن إلغاء طلب تم شحنه أو تسليمه. استخدم إجراء إرجاع الطلب بعد استلام المنتج فعليًا.',
                ]);
            }

            if ($newStatus === 'cancelled' && ! $wasCancelled) {
                $this->restoreOrderStock($lockedOrder);
            }

            $lockedOrder->status = $newStatus;
            $lockedOrder->save();
        });

        try {
            $order->refresh();
            if ($order->status !== $oldStatus && $order->email) {
                \Illuminate\Support\Facades\Mail::to($order->email)->send(new \App\Mail\OrderStatusChanged($order));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }

    /**
     * Restore only quantities proven by the original stock_out movement.
     * Warehouse allocations are parsed from the notes written by CheckoutController.
     */
    private function restoreOrderStock(Order $order): void
    {
        $movements = StockMovement::query()
            ->where('reference', $order->order_number)
            ->where('type', 'stock_out')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($movements->isEmpty()) {
            throw ValidationException::withMessages([
                'status' => 'تعذر إلغاء الطلب تلقائيًا: لم يتم العثور على حركة خصم مخزون مرتبطة بالطلب. يلزم فحصه يدويًا.',
            ]);
        }

        // Group by variant so an order containing more than one stock_out
        // movement for the same variant cannot be partially restored/skipped.
        foreach ($movements->groupBy('product_variant_id') as $variantId => $variantMovements) {
            $alreadyReturned = StockMovement::query()
                ->where('reference', $order->order_number)
                ->where('product_variant_id', $variantId)
                ->where('type', 'stock_in')
                ->where('notes', 'like', '%order-cancel-return:%')
                ->exists();

            if ($alreadyReturned) {
                continue;
            }

            $variant = ProductVariant::query()
                ->whereKey($variantId)
                ->lockForUpdate()
                ->first();

            if (! $variant) {
                throw ValidationException::withMessages([
                    'status' => 'تعذر إرجاع المخزون: أحد متغيرات المنتجات المرتبطة بالطلب غير موجود.',
                ]);
            }

            $totalQuantity = (int) $variantMovements->sum('quantity');
            if ($totalQuantity < 1) {
                throw ValidationException::withMessages([
                    'status' => 'تعذر إرجاع المخزون: كمية حركة الخصم غير صحيحة.',
                ]);
            }

            $hasWarehouseRows = ProductVariantStock::query()
                ->where('product_variant_id', $variant->id)
                ->exists();

            $combinedAllocations = [];
            foreach ($variantMovements as $movement) {
                $allocations = $this->parseWarehouseAllocations((string) $movement->notes);
                $allocationTotal = (int) array_sum(array_column($allocations, 'quantity'));

                if ($allocations) {
                    if ($allocationTotal !== (int) $movement->quantity) {
                        throw ValidationException::withMessages([
                            'status' => 'تعذر إرجاع المخزون بأمان: توزيع المستودعات لا يطابق كمية حركة الخصم. لم يتم إلغاء الطلب.',
                        ]);
                    }

                    foreach ($allocations as $allocation) {
                        $warehouse = DB::table('warehouses')
                            ->where('name', $allocation['warehouse_name'])
                            ->first();

                        if (! $warehouse) {
                            throw ValidationException::withMessages([
                                'status' => 'تعذر تحديد أحد المستودعات المسجلة في حركة الخصم. لم يتم إلغاء الطلب أو تعديل المخزون.',
                            ]);
                        }

                        $key = (int) $warehouse->id;
                        $combinedAllocations[$key] = ($combinedAllocations[$key] ?? 0)
                            + (int) $allocation['quantity'];
                    }
                } elseif ($hasWarehouseRows) {
                    // Never guess a warehouse when warehouse stock exists.
                    throw ValidationException::withMessages([
                        'status' => 'تعذر تحديد المستودع الأصلي لحركة الخصم. لم يتم تعديل المخزون؛ يلزم فحص الحركة.',
                    ]);
                }
            }

            $quantityBefore = (int) $variant->stock_quantity;

            if ($hasWarehouseRows) {
                if (array_sum($combinedAllocations) !== $totalQuantity) {
                    throw ValidationException::withMessages([
                        'status' => 'تعذر إرجاع المخزون بأمان: مجموع توزيع المستودعات لا يطابق إجمالي الخصم.',
                    ]);
                }

                foreach ($combinedAllocations as $warehouseId => $quantity) {
                    $warehouseStock = ProductVariantStock::query()
                        ->where('warehouse_id', $warehouseId)
                        ->where('product_variant_id', $variant->id)
                        ->lockForUpdate()
                        ->first();

                    if (! $warehouseStock) {
                        throw ValidationException::withMessages([
                            'status' => 'سجل مخزون المنتج غير موجود في أحد المستودعات. لم يتم إلغاء الطلب.',
                        ]);
                    }

                    $warehouseStock->quantity = (int) $warehouseStock->quantity + $quantity;
                    $warehouseStock->save();
                }

                $variant->stock_quantity = (int) ProductVariantStock::query()
                    ->where('product_variant_id', $variant->id)
                    ->get()
                    ->sum(function ($stock) {
                        return max(
                            (int) $stock->quantity
                            - (int) $stock->reserved_quantity
                            - (int) $stock->damaged_quantity
                            - (int) $stock->sample_quantity,
                            0
                        );
                    });
            } else {
                // Legacy single-balance stock: use only the aggregate balance
                // when no warehouse rows exist for this variant.
                $variant->stock_quantity = $quantityBefore + $totalQuantity;
            }

            $variant->save();

            StockMovement::create([
                'product_variant_id' => $variant->id,
                'type' => 'stock_in',
                'quantity' => $totalQuantity,
                'quantity_before' => $quantityBefore,
                'quantity_after' => (int) $variant->stock_quantity,
                'unit_cost' => $variantMovements->first()->unit_cost,
                'reference' => $order->order_number,
                'notes' => 'order-cancel-return: إرجاع مخزون بسبب إلغاء الطلب ' . $order->order_number,
                'user_id' => auth()->id(),
            ]);
        }
    }

    /**
     * Notes format currently written by CheckoutController:
     * "خصم مخزون بسبب طلب متجر | Warehouse A: 2، Warehouse B: 1"
     */
    private function parseWarehouseAllocations(string $notes): array
    {
        $separator = ' | ';
        $position = mb_strpos($notes, $separator);

        if ($position === false) {
            return [];
        }

        $raw = mb_substr($notes, $position + mb_strlen($separator));
        $parts = preg_split('/[،,]/u', $raw) ?: [];
        $allocations = [];

        foreach ($parts as $part) {
            if (! preg_match('/^\s*(.+):\s*(\d+)\s*$/u', trim($part), $matches)) {
                return [];
            }

            $name = trim($matches[1]);
            $quantity = (int) $matches[2];

            if ($name === '' || $quantity < 1) {
                return [];
            }

            $allocations[] = [
                'warehouse_name' => $name,
                'quantity' => $quantity,
            ];
        }

        return $allocations;
    }
}
