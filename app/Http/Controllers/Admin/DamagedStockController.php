<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\ProductVariantStock;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DamagedStockController extends Controller
{
    public function index(): View
    {
        $warehouses = Warehouse::query()
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        $stocks = ProductVariantStock::query()
            ->with([
                'warehouse',
                'variant.product',
            ])
            ->where('quantity', '>', 0)
            ->orderBy('warehouse_id')
            ->orderBy('product_variant_id')
            ->get();

        $movements = StockMovement::query()
            ->where('type', 'damaged')
            ->latest('id')
            ->limit(50)
            ->get();

        return view(
            'admin.inventory.damaged.index',
            compact('warehouses', 'stocks', 'movements')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'stock_id' => [
                'required',
                'integer',
                'exists:product_variant_stocks,id',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'reason' => [
                'required',
                'in:damaged,broken,expired,defective,other',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $stock = ProductVariantStock::query()
                ->lockForUpdate()
                ->findOrFail($validated['stock_id']);

            $quantity = (int) $validated['quantity'];

            if ($quantity > $stock->available_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'كمية الإتلاف أكبر من الكمية المتاحة.',
                ]);
            }

            $before = (int) $stock->damaged_quantity;
            $after = $before + $quantity;

            $stock->update([
                'damaged_quantity' => $after,
            ]);

            $this->syncVariantAvailableStock(
                $stock->product_variant_id
            );

            StockMovement::create([
                'product_variant_id' => $stock->product_variant_id,
                'type' => 'damaged',
                'quantity' => $quantity,
                'quantity_before' => $before,
                'quantity_after' => $after,
                'unit_cost' => null,
                'reference' => 'WH-' . $stock->warehouse_id,
                'notes' =>
                    'سبب الإتلاف: '
                    . $this->reasonLabel($validated['reason'])
                    . (
                        ! empty($validated['notes'])
                            ? ' - ' . $validated['notes']
                            : ''
                    ),
                'user_id' => auth()->id(),
            ]);
        });

        return back()->with(
            'success',
            'تم تسجيل عملية الإتلاف وتحديث المخزون بنجاح.'
        );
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

    private function reasonLabel(string $reason): string
    {
        return match ($reason) {
            'damaged' => 'تالف',
            'broken' => 'كسر أو تلف مادي',
            'expired' => 'منتهي الصلاحية',
            'defective' => 'عيب في المنتج',
            'other' => 'سبب آخر',
        };
    }
}
