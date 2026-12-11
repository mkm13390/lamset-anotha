<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReservation;
use App\Models\ProductReservationEvent;
use App\Models\ProductReservationPayment;
use App\Models\ProductVariant;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\SupplierTransaction;
use App\Models\StockMovement;
use App\Services\InventoryStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductReservation::query()->with(['items', 'payments', 'events.user']);

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', (string) $request->input('payment_status'));
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($builder) use ($term) {
                $builder->where('reservation_number', 'like', "%{$term}%")
                    ->orWhere('customer_name', 'like', "%{$term}%")
                    ->orWhere('customer_phone', 'like', "%{$term}%");
            });
        }

        $reservations = $query->latest()->paginate(20)->withQueryString();

        $counts = [
            'all' => ProductReservation::count(),
            'pending_approval' => ProductReservation::where('status', 'pending_approval')->count(),
            'approved' => ProductReservation::where('status', 'approved')->count(),
            'cancelled' => ProductReservation::where('status', 'cancelled')->count(),
        ];

        return view('admin.product-reservations.index', compact('reservations', 'counts'));
    }

    public function updateStatus(Request $request, ProductReservation $reservation)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending_approval,approved,cancelled'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $oldStatus = $reservation->status;

        DB::transaction(function () use ($reservation, $validated) {
            $locked = ProductReservation::query()
                ->with('items')
                ->lockForUpdate()
                ->findOrFail($reservation->id);

            $oldStatus = $locked->status;
            $newStatus = $validated['status'];

            if ($oldStatus === $newStatus) {
                return;
            }

            if ($newStatus === 'cancelled') {
                $hasPayments = ProductReservationPayment::where('product_reservation_id', $locked->id)->exists()
                    || (float) $locked->deposit_paid > 0;
                if ($hasPayments) {
                    throw ValidationException::withMessages([
                        'status' => 'لا يمكن إلغاء الحجز بعد تسجيل دفعة. سجّل/عالج الاسترداد أولاً.',
                    ]);
                }
            }

            // ══════════════════════════════════════════════════════
            // خصم المخزون عند الموافقة
            // ══════════════════════════════════════════════════════
            if ($newStatus === 'approved' && $oldStatus !== 'approved') {
                $shortfalls = $this->holdStock($locked);

                if (! empty($shortfalls)) {
                    $poNumber = $this->createShortfallPurchaseOrder($locked, $shortfalls);

                    // سجّل حدث يوضح الكميات الناقصة وأمر الشراء المُنشأ
                    $shortfallLines = collect($shortfalls)->map(
                        fn ($s) => sprintf(
                            '• %s — مطلوب: %d / متوفر: %d / ناقص: %d',
                            $s['name'],
                            $s['needed'],
                            $s['held'],
                            $s['shortfall']
                        )
                    )->implode("\n");

                    $poNote = $poNumber
                        ? "\nتم إنشاء أمر شراء تلقائي: {$poNumber}"
                        : "\nلم يُعثر على مورد سابق — أنشئ أمر الشراء يدوياً.";

                    ProductReservationEvent::create([
                        'product_reservation_id' => $locked->id,
                        'user_id'                => auth()->id(),
                        'event_type'             => 'stock_shortage',
                        'old_value'              => '',
                        'new_value'              => $poNumber ?? 'manual',
                        'description'            => "مخزون غير كافٍ — تم حجز المتوفر:\n{$shortfallLines}{$poNote}",
                    ]);
                }
            }

            // ══════════════════════════════════════════════════════
            // إرجاع المخزون عند الإلغاء (إذا كان محجوزاً سابقاً)
            // ══════════════════════════════════════════════════════
            if ($newStatus === 'cancelled' && $oldStatus === 'approved') {
                $this->releaseStock($locked);
            }

            $locked->status = $newStatus;
            if ($newStatus === 'approved') {
                $locked->approved_by  = auth()->id();
                $locked->approved_at  = now();
                $locked->confirmed_at = now();
                $locked->cancelled_at = null;
            } elseif ($newStatus === 'cancelled') {
                $locked->cancelled_at = now();
            } else {
                $locked->approved_by  = null;
                $locked->approved_at  = null;
                $locked->confirmed_at = null;
                $locked->cancelled_at = null;
            }
            $locked->save();

            ProductReservationEvent::create([
                'product_reservation_id' => $locked->id,
                'user_id'                => auth()->id(),
                'event_type'             => 'status_changed',
                'old_value'              => $oldStatus,
                'new_value'              => $newStatus,
                'description'            => $validated['note'] ?? 'تم تحديث حالة الحجز.',
            ]);
        });

        try {
            $reservation->refresh()->load('items');
            if ($reservation->status !== $oldStatus && $reservation->customer_email) {
                \Illuminate\Support\Facades\Mail::to($reservation->customer_email)->send(new \App\Mail\ReservationStatusChanged($reservation));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('admin.product-reservations.index', $request->query())
            ->with('success', 'تم تحديث حالة الحجز بنجاح.');
    }

    public function updateDeposit(Request $request, ProductReservation $reservation)
    {
        $validated = $request->validate([
            'deposit_amount' => ['required', 'numeric', 'min:0', 'max:' . (float) $reservation->subtotal],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($reservation, $validated) {
            $locked = ProductReservation::query()->lockForUpdate()->findOrFail($reservation->id);
            $oldAmount = (float) $locked->deposit_amount;
            $newAmount = round((float) $validated['deposit_amount'], 3);

            $depositPaid = (float) ProductReservationPayment::where('product_reservation_id', $locked->id)
                ->where('payment_type', 'deposit')->sum('amount');
            if ($newAmount < $depositPaid) {
                throw ValidationException::withMessages([
                    'deposit_amount' => 'قيمة العربون المطلوبة لا يمكن أن تقل عن العربون المسجل تحصيله.',
                ]);
            }

            $locked->deposit_amount = $newAmount;
            $locked->save();

            ProductReservationEvent::create([
                'product_reservation_id' => $locked->id,
                'user_id' => auth()->id(),
                'event_type' => 'deposit_requirement_updated',
                'old_value' => number_format($oldAmount, 3, '.', ''),
                'new_value' => number_format($newAmount, 3, '.', ''),
                'description' => $validated['note'] ?? 'تم تحديث قيمة العربون المطلوب.',
            ]);
        });

        return redirect()->route('admin.product-reservations.index', $request->query())
            ->with('success', 'تم تحديث العربون المطلوب.');
    }

    public function recordPayment(Request $request, ProductReservation $reservation)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_type' => ['required', 'in:deposit,balance'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($reservation, $validated) {
            $locked = ProductReservation::query()->lockForUpdate()->findOrFail($reservation->id);

            if ($locked->status !== 'approved') {
                throw ValidationException::withMessages([
                    'amount' => 'يجب الموافقة على الحجز قبل تسجيل أي دفعة.',
                ]);
            }

            $amount = round((float) $validated['amount'], 3);
            $paidSoFar = (float) ProductReservationPayment::where('product_reservation_id', $locked->id)->sum('amount');
            $remaining = round(max(0, (float) $locked->subtotal - $paidSoFar), 3);

            if ($amount > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'قيمة الدفعة أكبر من المبلغ المتبقي (' . number_format($remaining, 3) . ' ر.ع).',
                ]);
            }

            if ($validated['payment_type'] === 'deposit') {
                $depositPaidSoFar = (float) ProductReservationPayment::where('product_reservation_id', $locked->id)
                    ->where('payment_type', 'deposit')->sum('amount');
                $depositLeft = round(max(0, (float) $locked->deposit_amount - $depositPaidSoFar), 3);
                if ($amount > $depositLeft) {
                    throw ValidationException::withMessages([
                        'amount' => 'الدفعة تتجاوز العربون المطلوب المتبقي (' . number_format($depositLeft, 3) . ' ر.ع). اختر دفعة رصيد إذا كان العميل يسدد باقي المبلغ.',
                    ]);
                }
            }

            ProductReservationPayment::create([
                'product_reservation_id' => $locked->id,
                'received_by' => auth()->id(),
                'payment_type' => $validated['payment_type'],
                'amount' => $amount,
                'payment_method' => $validated['payment_method'] ?? null,
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $newPaid = round($paidSoFar + $amount, 3);
            $newDepositPaid = $validated['payment_type'] === 'deposit'
                ? round((float) $locked->deposit_paid + $amount, 3)
                : (float) $locked->deposit_paid;

            $locked->deposit_paid = $newDepositPaid;
            $locked->remaining_amount = round(max(0, (float) $locked->subtotal - $newPaid), 3);
            $locked->payment_status = $locked->remaining_amount <= 0 ? 'paid' : 'partial';
            $locked->save();

            ProductReservationEvent::create([
                'product_reservation_id' => $locked->id,
                'user_id' => auth()->id(),
                'event_type' => 'payment_received',
                'old_value' => number_format($remaining, 3, '.', ''),
                'new_value' => number_format($locked->remaining_amount, 3, '.', ''),
                'description' => 'تم تسجيل دفعة ' . ($validated['payment_type'] === 'deposit' ? 'عربون' : 'سداد رصيد') . ' بقيمة ' . number_format($amount, 3) . ' ر.ع.',
            ]);
        });

        return redirect()->route('admin.product-reservations.index', $request->query())
            ->with('success', 'تم تسجيل الدفعة وتحديث المبلغ المتبقي.');
    }

    // ══════════════════════════════════════════════════════════════
    // خصم المخزون عند الموافقة — يحجز المتوفر ويُرجع قائمة النواقص
    // ══════════════════════════════════════════════════════════════
    private function holdStock(ProductReservation $reservation): array
    {
        $shortfalls = [];
        $inventory  = app(InventoryStockService::class);
        $warehouse  = $inventory->defaultWarehouseForUpdate();

        foreach ($reservation->items as $item) {
            if (! $item->product_variant_id || (int) $item->quantity < 1) {
                continue;
            }

            $variant      = ProductVariant::query()
                ->with('product')
                ->lockForUpdate()
                ->findOrFail($item->product_variant_id);

            $warehouseStk = $inventory->stockForUpdate($warehouse->id, $variant->id);

            $available = $warehouseStk->available_quantity;
            $needed    = (int) $item->quantity;
            $holdQty   = min($available, $needed);   // ما يمكن حجزه الآن
            $shortfall = $needed - $holdQty;          // ما ينقص

            // احجز ما هو متوفر (قد يكون صفراً)
            if ($holdQty > 0) {
                $stockBefore = $variant->stock_quantity;

                $warehouseStk->update([
                    'reserved_quantity' => (int) $warehouseStk->reserved_quantity + $holdQty,
                ]);

                $stockAfter = $inventory->syncVariant($variant->id);

                StockMovement::create([
                    'product_variant_id' => $variant->id,
                    'type'               => 'reservation_hold',
                    'quantity'           => $holdQty,
                    'quantity_before'    => $stockBefore,
                    'quantity_after'     => $stockAfter,
                    'unit_cost'          => $item->unit_price ?? null,
                    'reference'          => $reservation->reservation_number,
                    'notes'              => "حجز مخزون ({$holdQty} من {$needed}) للحجز " . $reservation->reservation_number,
                    'user_id'            => auth()->id(),
                ]);
            }

            // سجّل النقص إن وُجد
            if ($shortfall > 0) {
                $shortfalls[] = [
                    'variant_id'    => $item->product_variant_id,
                    'product_id'    => $variant->product_id,
                    'name'          => $item->product_name_ar ?? ($variant->product->name_ar ?? 'منتج'),
                    'name_en'       => $item->product_name_en ?? ($variant->product->name_en ?? null),
                    'sku'           => $item->sku ?? $variant->sku,
                    'color_name_ar' => $item->color_name_ar ?? $variant->color_name_ar,
                    'color_name_en' => $item->color_name_en ?? $variant->color_name_en,
                    'size'          => $item->size ?? $variant->size,
                    'needed'        => $needed,
                    'held'          => $holdQty,
                    'shortfall'     => $shortfall,
                    'unit_price'    => (float) ($item->unit_price ?? 0),
                ];
            }
        }

        return $shortfalls;
    }

    // ══════════════════════════════════════════════════════════════
    // إنشاء أمر شراء تلقائي للكميات الناقصة
    // يبحث عن آخر مورد زوّد هذا المنتج — إن لم يجد يتجاوز بهدوء
    // ══════════════════════════════════════════════════════════════
    private function createShortfallPurchaseOrder(
        ProductReservation $reservation,
        array $shortfalls
    ): ?string {
        // ابحث عن آخر مورد قدّم هذه المتغيرات
        $variantIds = array_column($shortfalls, 'variant_id');

        $supplierRow = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_orders.id', '=', 'purchase_order_items.purchase_order_id')
            ->whereIn('purchase_order_items.product_variant_id', $variantIds)
            ->where('purchase_orders.status', '!=', 'cancelled')
            ->orderByDesc('purchase_orders.created_at')
            ->select('purchase_orders.supplier_id')
            ->first();

        $supplier = $supplierRow
            ? Supplier::find($supplierRow->supplier_id)
            : null;

        if (! $supplier) {
            return null; // لا مورد → أمر الشراء يدوي
        }

        // احسب الإجمالي
        $subtotal = round(
            collect($shortfalls)->sum(fn ($s) => $s['shortfall'] * $s['unit_price']),
            3
        );

        // أنشئ رقم أمر شراء فريد
        do {
            $poNumber = 'PO-RES-' . now()->format('YmdHis') . '-' . random_int(100, 999);
        } while (PurchaseOrder::where('purchase_number', $poNumber)->exists());

        $purchase = PurchaseOrder::create([
            'purchase_number'          => $poNumber,
            'supplier_id'              => $supplier->id,
            'user_id'                  => auth()->id(),
            'order_date'               => now()->toDateString(),
            'status'                   => 'draft',
            'payment_status'           => 'unpaid',
            'currency'                 => 'OMR',
            'subtotal'                 => $subtotal,
            'discount_amount'          => 0,
            'shipping_amount'          => 0,
            'tax_amount'               => 0,
            'total'                    => $subtotal,
            'paid_amount'              => 0,
            'balance_due'              => $subtotal,
            'notes'                    => 'أمر شراء تلقائي من الحجز ' . $reservation->reservation_number,
        ]);

        // أضف الأصناف الناقصة
        foreach ($shortfalls as $s) {
            $lineTotal = round($s['shortfall'] * $s['unit_price'], 3);

            $purchase->items()->create([
                'product_id'         => $s['product_id'],
                'product_variant_id' => $s['variant_id'],
                'product_name_ar'    => $s['name'],
                'product_name_en'    => $s['name_en'],
                'sku'                => $s['sku'],
                'color_name_ar'      => $s['color_name_ar'],
                'color_name_en'      => $s['color_name_en'],
                'size'               => $s['size'],
                'quantity_ordered'   => $s['shortfall'],
                'quantity_received'  => 0,
                'unit_cost'          => $s['unit_price'],
                'discount_amount'    => 0,
                'tax_amount'         => 0,
                'line_total'         => $lineTotal,
                'notes'              => 'ناقص من الحجز ' . $reservation->reservation_number,
            ]);
        }

        // حدّث رصيد المورد
        $newBalance = round((float) $supplier->current_balance + $subtotal, 3);
        $supplier->update(['current_balance' => $newBalance]);

        SupplierTransaction::create([
            'supplier_id'       => $supplier->id,
            'purchase_order_id' => $purchase->id,
            'user_id'           => auth()->id(),
            'type'              => 'purchase',
            'transaction_date'  => now()->toDateString(),
            'debit'             => $subtotal,
            'credit'            => 0,
            'balance_after'     => $newBalance,
            'reference'         => $poNumber,
            'description'       => 'طلب شراء تلقائي من الحجز ' . $reservation->reservation_number,
        ]);

        return $poNumber;
    }

    // ══════════════════════════════════════════════════════════════
    // إرجاع المخزون عند إلغاء الحجز
    // ══════════════════════════════════════════════════════════════
    private function releaseStock(ProductReservation $reservation): void
    {
        // تحقق: هل سبق خصم هذا الحجز فعلاً؟
        $wasHeld = StockMovement::where('reference', $reservation->reservation_number)
            ->where('type', 'reservation_hold')
            ->exists();

        if (! $wasHeld) {
            return; // لا يوجد خصم سابق — لا داعي للإرجاع
        }

        $inventory = app(InventoryStockService::class);
        $warehouse = $inventory->defaultWarehouseForUpdate();

        foreach ($reservation->items as $item) {
            if (! $item->product_variant_id || (int) $item->quantity < 1) {
                continue;
            }

            // تحقق أن هذا الصنف بالذات كان مخصوماً
            $wasItemHeld = StockMovement::where('reference', $reservation->reservation_number)
                ->where('type', 'reservation_hold')
                ->where('product_variant_id', $item->product_variant_id)
                ->exists();

            if (! $wasItemHeld) {
                continue;
            }

            $variant = ProductVariant::query()
                ->lockForUpdate()
                ->findOrFail($item->product_variant_id);

            $warehouseStk = $inventory->stockForUpdate($warehouse->id, $variant->id);
            $needed       = (int) $item->quantity;

            $stockBefore = $variant->stock_quantity;
            $warehouseStk->update([
                'reserved_quantity' => max(0, (int) $warehouseStk->reserved_quantity - $needed),
            ]);

            $stockAfter = $inventory->syncVariant($variant->id);

            StockMovement::create([
                'product_variant_id' => $variant->id,
                'type'               => 'reservation_release',
                'quantity'           => $needed,
                'quantity_before'    => $stockBefore,
                'quantity_after'     => $stockAfter,
                'unit_cost'          => $item->unit_price ?? null,
                'reference'          => $reservation->reservation_number,
                'notes'              => 'إفراج عن مخزون بسبب إلغاء الحجز ' . $reservation->reservation_number,
                'user_id'            => auth()->id(),
            ]);
        }
    }
}
