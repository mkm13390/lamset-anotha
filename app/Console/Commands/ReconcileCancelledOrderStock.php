<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\ProductVariantStock;
use App\Models\StockMovement;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReconcileCancelledOrderStock extends Command
{
    protected $signature = 'stock:reconcile-cancelled-orders {--apply : Apply changes. Without this option, only show a dry-run report.}';

    protected $description = 'Safely restore stock for cancelled orders that have not already been returned.';

    public function handle(): int
    {
        $apply = (bool) $this->option('apply');
        $this->info($apply ? 'وضع التنفيذ الفعلي مفعّل.' : 'وضع المعاينة فقط: لن يتم تعديل قاعدة البيانات.');

        $orders = Order::query()
            ->where('status', 'cancelled')
            ->orderBy('id')
            ->get();

        $restorable = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($orders as $order) {
            $movements = StockMovement::query()
                ->where('reference', $order->order_number)
                ->where('type', 'stock_out')
                ->orderBy('id')
                ->get();

            if ($movements->isEmpty()) {
                $this->warn("طلب {$order->order_number}: لا توجد حركة stock_out؛ تخطّي للمراجعة.");
                $skipped++;
                continue;
            }

            foreach ($movements as $movement) {
                $alreadyReturned = StockMovement::query()
                    ->where('reference', $order->order_number)
                    ->where('product_variant_id', $movement->product_variant_id)
                    ->where('type', 'stock_in')
                    ->where('notes', 'like', '%order-cancel-return:%')
                    ->exists();

                if ($alreadyReturned) {
                    $skipped++;
                    continue;
                }

                try {
                    $plan = $this->buildRestorePlan($order, $movement);
                    if (! $plan) {
                        $this->warn("طلب {$order->order_number} / Variant {$movement->product_variant_id}: توزيع المخزون غير واضح؛ تخطّي.");
                        $skipped++;
                        continue;
                    }

                    $restorable++;
                    $this->line("طلب {$order->order_number} | Variant {$movement->product_variant_id} | كمية {$movement->quantity} | {$plan['description']}");

                    if ($apply) {
                        DB::transaction(function () use ($order, $movement, $plan) {
                            $freshMovement = StockMovement::query()
                                ->whereKey($movement->id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            $duplicate = StockMovement::query()
                                ->where('reference', $order->order_number)
                                ->where('product_variant_id', $freshMovement->product_variant_id)
                                ->where('type', 'stock_in')
                                ->where('notes', 'like', '%order-cancel-return:%')
                                ->exists();

                            if ($duplicate) {
                                return;
                            }

                            $variant = ProductVariant::query()
                                ->whereKey($freshMovement->product_variant_id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            foreach ($plan['allocations'] as $allocation) {
                                $stock = ProductVariantStock::query()
                                    ->where('warehouse_id', $allocation['warehouse_id'])
                                    ->where('product_variant_id', $variant->id)
                                    ->lockForUpdate()
                                    ->firstOrFail();
                                $stock->quantity = (int) $stock->quantity + $allocation['quantity'];
                                $stock->save();
                            }

                            if ($plan['warehouse_based']) {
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
                                $variant->stock_quantity = (int) $variant->stock_quantity + (int) $freshMovement->quantity;
                            }
                            $variant->save();

                            StockMovement::create([
                                'product_variant_id' => $variant->id,
                                'type' => 'stock_in',
                                'quantity' => (int) $freshMovement->quantity,
                                'quantity_before' => (int) $freshMovement->quantity_after,
                                'quantity_after' => (int) $variant->stock_quantity,
                                'unit_cost' => $freshMovement->unit_cost,
                                'reference' => $order->order_number,
                                'notes' => 'order-cancel-return: استعادة تاريخية لمخزون طلب ملغى ' . $order->order_number,
                                'user_id' => null,
                            ]);
                        });
                    }
                } catch (\Throwable $e) {
                    $errors++;
                    $this->error("طلب {$order->order_number}: {$e->getMessage()}");
                }
            }
        }

        $this->newLine();
        $this->table(['النتيجة', 'العدد'], [
            ['حركات قابلة للاستعادة' . ($apply ? ' / تمت محاولة تنفيذها' : ''), $restorable],
            ['حركات متخطاة / سبق إرجاعها', $skipped],
            ['أخطاء تحتاج مراجعة', $errors],
        ]);

        if (! $apply) {
            $this->comment('إذا راجعت التقرير وأخذت نسخة احتياطية، أعد التشغيل مع --apply لتنفيذ الاستعادة.');
        }

        return $errors > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function buildRestorePlan(Order $order, StockMovement $movement): ?array
    {
        $notes = (string) $movement->notes;
        $marker = ' | ';
        $position = mb_strpos($notes, $marker);
        $raw = $position === false ? '' : mb_substr($notes, $position + mb_strlen($marker));

        if ($raw !== '') {
            $parts = preg_split('/[،,]/u', $raw) ?: [];
            $allocations = [];
            $sum = 0;

            foreach ($parts as $part) {
                if (! preg_match('/^\s*(.+):\s*(\d+)\s*$/u', trim($part), $matches)) {
                    return null;
                }

                $warehouseName = trim($matches[1]);
                $quantity = (int) $matches[2];
                if ($warehouseName === '' || $quantity < 1) {
                    return null;
                }

                $warehouse = DB::table('warehouses')->where('name', $warehouseName)->first();
                if (! $warehouse) {
                    return null;
                }

                $stockExists = ProductVariantStock::query()
                    ->where('warehouse_id', $warehouse->id)
                    ->where('product_variant_id', $movement->product_variant_id)
                    ->exists();
                if (! $stockExists) {
                    return null;
                }

                $allocations[] = [
                    'warehouse_id' => (int) $warehouse->id,
                    'quantity' => $quantity,
                ];
                $sum += $quantity;
            }

            if ($sum !== (int) $movement->quantity) {
                return null;
            }

            return [
                'warehouse_based' => true,
                'allocations' => $allocations,
                'description' => 'استعادة إلى المستودع الأصلي',
            ];
        }

        // Only use the legacy aggregate balance if this variant has no warehouse rows.
        $hasWarehouseRows = ProductVariantStock::query()
            ->where('product_variant_id', $movement->product_variant_id)
            ->exists();

        if ($hasWarehouseRows) {
            return null;
        }

        return [
            'warehouse_based' => false,
            'allocations' => [],
            'description' => 'رصيد المنتج القديم (دون توزيع مستودعات)',
        ];
    }
}
