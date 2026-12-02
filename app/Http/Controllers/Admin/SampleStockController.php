<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\ProductVariantStock;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SampleStockController extends Controller
{
    public function index(): View
    {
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
            ->where('type', 'sample')
            ->with('variant.product')
            ->latest('id')
            ->limit(50)
            ->get();

        return view(
            'admin.inventory.samples.index',
            compact('stocks', 'movements')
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
            'action' => [
                'required',
                'in:issue,return',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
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
            $before = (int) $stock->sample_quantity;

            if ($validated['action'] === 'issue') {
                if ($quantity > $stock->available_quantity) {
                    throw ValidationException::withMessages([
                        'quantity' =>
                            'كمية العينات أكبر من الكمية المتاحة.',
                    ]);
                }

                $after = $before + $quantity;
            } else {
                if ($quantity > $before) {
                    throw ValidationException::withMessages([
                        'quantity' =>
                            'الكمية المرجعة أكبر من كمية العينات الحالية.',
                    ]);
                }

                $after = $before - $quantity;
            }

            $stock->update([
                'sample_quantity' => $after,
            ]);

            $this->syncVariantAvailableStock(
                $stock->product_variant_id
            );

            StockMovement::create([
                'product_variant_id' =>
                    $stock->product_variant_id,
                'type' => 'sample',
                'quantity' => $quantity,
                'quantity_before' => $before,
                'quantity_after' => $after,
                'unit_cost' => null,
                'reference' => 'WH-' . $stock->warehouse_id,
                'notes' =>
                    (
                        $validated['action'] === 'issue'
                            ? 'صرف عينة'
                            : 'إرجاع عينة'
                    )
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
            $validated['action'] === 'issue'
                ? 'تم صرف العينة وتحديث المخزون.'
                : 'تم إرجاع العينة وتحديث المخزون.'
        );
    }

    private function syncVariantAvailableStock(
        int $variantId
    ): void {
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
