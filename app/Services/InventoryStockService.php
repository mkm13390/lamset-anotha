<?php

namespace App\Services;

use App\Models\ProductVariant;
use App\Models\ProductVariantStock;
use App\Models\Warehouse;
use Illuminate\Validation\ValidationException;

class InventoryStockService
{
    public function defaultWarehouseForUpdate(): Warehouse
    {
        $warehouse = Warehouse::query()
            ->where('is_default', true)
            ->where('is_active', true)
            ->lockForUpdate()
            ->first();

        if (! $warehouse) {
            throw ValidationException::withMessages([
                'inventory' => 'لا يوجد مخزن افتراضي مفعل.',
            ]);
        }

        return $warehouse;
    }

    public function stockForUpdate(
        int $warehouseId,
        int $variantId,
        bool $create = true
    ): ?ProductVariantStock {
        $stock = ProductVariantStock::query()
            ->where('warehouse_id', $warehouseId)
            ->where('product_variant_id', $variantId)
            ->lockForUpdate()
            ->first();

        if (! $stock && $create) {
            $stock = ProductVariantStock::create([
                'warehouse_id' => $warehouseId,
                'product_variant_id' => $variantId,
                'quantity' => 0,
                'reserved_quantity' => 0,
                'damaged_quantity' => 0,
                'sample_quantity' => 0,
                'reorder_level' => 0,
                'reorder_quantity' => 0,
            ]);
        }

        return $stock;
    }

    public function syncVariant(int $variantId): int
    {
        $available = ProductVariantStock::query()
            ->where('product_variant_id', $variantId)
            ->get()
            ->sum(fn (ProductVariantStock $stock) => $stock->available_quantity);

        ProductVariant::query()
            ->whereKey($variantId)
            ->update([
                'stock_quantity' => (int) $available,
            ]);

        return (int) $available;
    }
}
