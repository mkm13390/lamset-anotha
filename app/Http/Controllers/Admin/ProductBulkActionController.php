<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductBulkPreset;
use App\Models\ProductBulkRun;
use App\Models\ProductVariant;
use App\Models\ProductVariantStock;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductBulkActionController extends Controller
{
    private const ACTIONS = [
        'price_set',
        'price_add',
        'price_sub',
        'price_up_percent',
        'price_down_percent',
        'sale_set',
        'stock_set',
        'stock_add',
        'stock_sub',
        'status_on',
        'status_off',
    ];

    public function index(Request $request): View
    {
        $productId = $request->integer('product_id');

        $products = Product::query()
            ->orderBy('name_ar')
            ->get(['id', 'name_ar', 'sku']);

        $selectedProduct = null;
        $variants = collect();

        if ($productId) {
            $selectedProduct = Product::query()->find($productId);

            if ($selectedProduct) {
                $variants = ProductVariant::query()
                    ->where('product_id', $selectedProduct->id)
                    ->orderBy('id')
                    ->get();
            }
        }

        $warehouses = Warehouse::query()
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        $presets = ProductBulkPreset::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $runs = ProductBulkRun::query()
            ->latest('id')
            ->limit(20)
            ->get();

        return view('admin.products.bulk', compact(
            'products',
            'selectedProduct',
            'variants',
            'warehouses',
            'presets',
            'runs'
        ));
    }

    public function apply(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_ids' => ['required', 'array', 'min:1'],
            'variant_ids.*' => ['required', 'integer', 'exists:product_variants,id'],
            'action' => ['required', 'in:' . implode(',', self::ACTIONS)],
            'value' => ['nullable', 'numeric'],
            'warehouse_id' => ['nullable', 'integer', 'exists:warehouses,id'],
        ]);

        $action = $validated['action'];
        $value = array_key_exists('value', $validated) && $validated['value'] !== null
            ? round((float) $validated['value'], 3)
            : null;

        if ($this->needsValue($action) && $value === null) {
            throw ValidationException::withMessages([
                'value' => 'أدخل قيمة للعملية.',
            ]);
        }

        if ($this->isStockAction($action) && empty($validated['warehouse_id'])) {
            throw ValidationException::withMessages([
                'warehouse_id' => 'اختر المخزن قبل تنفيذ أمر المخزون.',
            ]);
        }

        if (in_array($action, ['price_set', 'sale_set', 'stock_set'], true) && $value < 0) {
            throw ValidationException::withMessages([
                'value' => 'لا يمكن أن تكون القيمة سالبة.',
            ]);
        }

        if (in_array($action, ['price_up_percent', 'price_down_percent'], true) && $value < 0) {
            throw ValidationException::withMessages([
                'value' => 'النسبة يجب أن تكون صفرًا أو أكبر.',
            ]);
        }

        $productId = (int) $validated['product_id'];
        $variantIds = array_values(array_unique(array_map('intval', $validated['variant_ids'])));
        $warehouseId = ! empty($validated['warehouse_id'])
            ? (int) $validated['warehouse_id']
            : null;

        $reference = 'BULK-' . now()->format('YmdHis') . '-' . random_int(1000, 9999);

        DB::transaction(function () use (
            $productId,
            $variantIds,
            $action,
            $value,
            $warehouseId,
            $reference
        ) {
            $variants = ProductVariant::query()
                ->where('product_id', $productId)
                ->whereIn('id', $variantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($variants->count() !== count($variantIds)) {
                throw ValidationException::withMessages([
                    'variant_ids' => 'بعض الخيارات المحددة لا تتبع هذا المنتج.',
                ]);
            }

            $snapshot = [];

            foreach ($variants as $variant) {
                $stocksBefore = ProductVariantStock::query()
                    ->where('product_variant_id', $variant->id)
                    ->orderBy('warehouse_id')
                    ->get()
                    ->map(fn ($stock) => [
                        'warehouse_id' => (int) $stock->warehouse_id,
                        'quantity' => (int) $stock->quantity,
                        'reserved_quantity' => (int) $stock->reserved_quantity,
                        'damaged_quantity' => (int) $stock->damaged_quantity,
                        'sample_quantity' => (int) $stock->sample_quantity,
                        'reorder_level' => (int) $stock->reorder_level,
                        'reorder_quantity' => (int) $stock->reorder_quantity,
                    ])
                    ->values()
                    ->all();

                $snapshot[] = [
                    'variant_id' => (int) $variant->id,
                    'price' => $variant->getRawOriginal('price'),
                    'is_active' => (bool) $variant->is_active,
                    'stock_quantity' => (int) ($variant->stock_quantity ?? 0),
                    'stocks' => $stocksBefore,
                ];

                if ($this->isPriceAction($action)) {
                    $this->applyPrice($variant, $action, (float) $value);
                } elseif ($this->isStockAction($action)) {
                    $this->applyStock(
                        $variant,
                        $warehouseId,
                        $action,
                        (int) round((float) $value),
                        $reference
                    );
                } elseif ($action === 'status_on') {
                    $variant->update(['is_active' => true]);
                } elseif ($action === 'status_off') {
                    $variant->update(['is_active' => false]);
                }
            }

            ProductBulkRun::create([
                'user_id' => auth()->id(),
                'product_id' => $productId,
                'action' => $action,
                'value' => $value,
                'warehouse_id' => $warehouseId,
                'variant_count' => count($variantIds),
                'reference' => $reference,
                'snapshot_json' => json_encode(
                    $snapshot,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                ),
            ]);
        });

        return back()->with(
            'success',
            'تم تنفيذ الأمر الجماعي على ' . count($variantIds) . ' خيارًا بنجاح.'
        );
    }

    public function undo(ProductBulkRun $run): RedirectResponse
    {
        if ($run->undone_at) {
            throw ValidationException::withMessages([
                'undo' => 'تم التراجع عن هذه العملية مسبقًا.',
            ]);
        }

        $snapshot = json_decode((string) $run->snapshot_json, true);

        if (! is_array($snapshot)) {
            throw ValidationException::withMessages([
                'undo' => 'تعذر قراءة نسخة التراجع لهذه العملية.',
            ]);
        }

        DB::transaction(function () use ($run, $snapshot) {
            foreach ($snapshot as $item) {
                $variantId = (int) ($item['variant_id'] ?? 0);

                $variant = ProductVariant::query()
                    ->lockForUpdate()
                    ->find($variantId);

                if (! $variant) {
                    continue;
                }

                $variant->update([
                    'price' => $item['price'] ?? null,
                    'is_active' => (bool) ($item['is_active'] ?? true),
                ]);

                $stockMap = [];
                foreach (($item['stocks'] ?? []) as $stockItem) {
                    $stockMap[(int) $stockItem['warehouse_id']] = $stockItem;
                }

                if ($this->isStockAction($run->action) && $run->warehouse_id) {
                    $targetWarehouseId = (int) $run->warehouse_id;

                    $target = ProductVariantStock::query()
                        ->where('warehouse_id', $targetWarehouseId)
                        ->where('product_variant_id', $variantId)
                        ->lockForUpdate()
                        ->first();

                    $before = $target ? (int) $target->quantity : 0;

                    if (isset($stockMap[$targetWarehouseId])) {
                        $original = $stockMap[$targetWarehouseId];

                        $target = ProductVariantStock::query()->updateOrCreate(
                            [
                                'warehouse_id' => $targetWarehouseId,
                                'product_variant_id' => $variantId,
                            ],
                            [
                                'quantity' => (int) $original['quantity'],
                                'reserved_quantity' => (int) $original['reserved_quantity'],
                                'damaged_quantity' => (int) $original['damaged_quantity'],
                                'sample_quantity' => (int) $original['sample_quantity'],
                                'reorder_level' => (int) $original['reorder_level'],
                                'reorder_quantity' => (int) $original['reorder_quantity'],
                            ]
                        );

                        $after = (int) $original['quantity'];
                    } else {
                        if ($target) {
                            $target->update(['quantity' => 0]);
                        }
                        $after = 0;
                    }

                    if ($before !== $after) {
                        StockMovement::create([
                            'product_variant_id' => $variantId,
                            'type' => $after > $before ? 'adjustment_in' : 'adjustment_out',
                            'quantity' => abs($after - $before),
                            'quantity_before' => $before,
                            'quantity_after' => $after,
                            'unit_cost' => null,
                            'reference' => 'UNDO-' . $run->reference,
                            'notes' => 'تراجع عن أمر جماعي',
                            'user_id' => auth()->id(),
                        ]);
                    }

                    $this->syncVariantAvailableStock($variantId);
                } else {
                    $variant->update([
                        'stock_quantity' => (int) ($item['stock_quantity'] ?? 0),
                    ]);
                }
            }

            $run->update(['undone_at' => now()]);
        });

        return back()->with('success', 'تم التراجع عن العملية بنجاح.');
    }

    public function storePreset(Request $request): RedirectResponse
    {
        $validated = $this->presetValidation($request);

        ProductBulkPreset::create($validated + [
            'is_active' => true,
        ]);

        return back()->with('success', 'تمت إضافة الأمر المحفوظ.');
    }

    public function updatePreset(
        Request $request,
        ProductBulkPreset $preset
    ): RedirectResponse {
        $preset->update($this->presetValidation($request));

        return back()->with('success', 'تم تعديل الأمر المحفوظ.');
    }

    public function togglePreset(ProductBulkPreset $preset): RedirectResponse
    {
        $preset->update([
            'is_active' => ! $preset->is_active,
        ]);

        return back()->with(
            'success',
            $preset->is_active ? 'تم تفعيل الأمر.' : 'تم إيقاف الأمر.'
        );
    }

    private function presetValidation(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'action' => ['required', 'in:' . implode(',', self::ACTIONS)],
            'default_value' => ['nullable', 'numeric'],
            'warehouse_id' => ['nullable', 'integer', 'exists:warehouses,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function needsValue(string $action): bool
    {
        return ! in_array($action, ['status_on', 'status_off'], true);
    }

    private function isPriceAction(string $action): bool
    {
        return in_array($action, [
            'price_set',
            'price_add',
            'price_sub',
            'price_up_percent',
            'price_down_percent',
            'sale_set',
        ], true);
    }

    private function isStockAction(string $action): bool
    {
        return in_array($action, [
            'stock_set',
            'stock_add',
            'stock_sub',
        ], true);
    }

    private function applyPrice(
        ProductVariant $variant,
        string $action,
        float $value
    ): void {
        $current = (float) ($variant->getRawOriginal('price') ?? 0);

        $new = match ($action) {
            'price_set', 'sale_set' => $value,
            'price_add' => $current + $value,
            'price_sub' => $current - $value,
            'price_up_percent' => $current * (1 + ($value / 100)),
            'price_down_percent' => $current * (1 - ($value / 100)),
            default => $current,
        };

        $variant->update([
            'price' => round(max(0, $new), 3),
        ]);
    }

    private function applyStock(
        ProductVariant $variant,
        int $warehouseId,
        string $action,
        int $value,
        string $reference
    ): void {
        if ($value < 0) {
            throw ValidationException::withMessages([
                'value' => 'كمية المخزون يجب أن تكون صفرًا أو أكبر.',
            ]);
        }

        $stock = ProductVariantStock::query()
            ->where('warehouse_id', $warehouseId)
            ->where('product_variant_id', $variant->id)
            ->lockForUpdate()
            ->first();

        if (! $stock) {
            $stock = ProductVariantStock::create([
                'warehouse_id' => $warehouseId,
                'product_variant_id' => $variant->id,
                'quantity' => 0,
                'reserved_quantity' => 0,
                'damaged_quantity' => 0,
                'sample_quantity' => 0,
                'reorder_level' => 0,
                'reorder_quantity' => 0,
            ]);
        }

        $before = (int) $stock->quantity;

        $after = match ($action) {
            'stock_set' => $value,
            'stock_add' => $before + $value,
            'stock_sub' => max(0, $before - $value),
            default => $before,
        };

        if ($before !== $after) {
            $stock->update(['quantity' => $after]);

            StockMovement::create([
                'product_variant_id' => $variant->id,
                'type' => $after > $before ? 'adjustment_in' : 'adjustment_out',
                'quantity' => abs($after - $before),
                'quantity_before' => $before,
                'quantity_after' => $after,
                'unit_cost' => null,
                'reference' => $reference,
                'notes' => 'تعديل جماعي للمخزون - مخزن #' . $warehouseId,
                'user_id' => auth()->id(),
            ]);
        }

        $this->syncVariantAvailableStock($variant->id);
    }

    private function syncVariantAvailableStock(int $variantId): void
    {
        $available = ProductVariantStock::query()
            ->where('product_variant_id', $variantId)
            ->get()
            ->sum(
                fn ($stock) =>
                    max(
                        (int) $stock->quantity
                        - (int) $stock->reserved_quantity
                        - (int) $stock->damaged_quantity
                        - (int) $stock->sample_quantity,
                        0
                    )
            );

        ProductVariant::query()
            ->whereKey($variantId)
            ->update([
                'stock_quantity' => $available,
            ]);
    }
}
