<?php

namespace App\Services;

use App\Models\AbandonedCart;
use App\Models\ProductVariant;
use App\Models\ProductVariantStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StorefrontCartService
{
    public function refresh(array $cart): array
    {
        if (empty($cart)) {
            return $cart;
        }

        $variantIds = collect($cart)
            ->pluck('product_variant_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $variants = ProductVariant::query()
            ->with('product')
            ->whereIn('id', $variantIds)
            ->get()
            ->keyBy('id');

        foreach ($cart as $key => $item) {
            $variant = $variants->get(
                (int) ($item['product_variant_id'] ?? 0)
            );

            if (
                ! $variant
                || ! $variant->is_active
                || ! $variant->product?->is_active
            ) {
                $cart[$key]['stock_quantity'] = 0;
                continue;
            }

            $cart[$key]['price'] = round(
                $variant->price !== null
                    ? (float) $variant->price
                    : (float) ($variant->product->price ?? 0),
                3
            );

            $cart[$key]['stock_quantity'] =
                $this->availableStock($variant);
        }

        return $cart;
    }

    public function subtotal(array $cart): float
    {
        return round(
            (float) collect($cart)->sum(
                fn ($item) =>
                    ((float) ($item['price'] ?? 0))
                    * ((int) ($item['quantity'] ?? 0))
            ),
            3
        );
    }

    public function hasStockIssues(array $cart): bool
    {
        return collect($cart)->contains(function ($item) {
            $quantity = (int) ($item['quantity'] ?? 0);
            $available = (int)
                ($item['stock_quantity'] ?? 0);

            return $available <= 0
                || $quantity > $available;
        });
    }

    public function availableStock(
        ProductVariant $variant
    ): int {
        $stocks = ProductVariantStock::query()
            ->where('product_variant_id', $variant->id)
            ->get();

        if ($stocks->isEmpty()) {
            return max(
                (int) ($variant->stock_quantity ?? 0),
                0
            );
        }

        return (int) $stocks->sum(function ($stock) {
            return max(
                (int) $stock->quantity
                - (int) $stock->reserved_quantity
                - (int) $stock->damaged_quantity
                - (int) $stock->sample_quantity,
                0
            );
        });
    }

    public function syncAbandonedCart(
        Request $request,
        array $cart,
        array $customer = []
    ): void {
        if (
            ! Schema::hasTable('abandoned_carts')
            || ! Schema::hasTable('abandoned_cart_items')
        ) {
            return;
        }

        AbandonedCart::query()
            ->where('status', 'active')
            ->where(
                'last_activity_at',
                '<',
                now()->subHours(2)
            )
            ->update([
                'status' => 'abandoned',
                'abandoned_at' => now(),
            ]);

        $sessionKey = $request->session()->getId();

        if ($sessionKey === '') {
            return;
        }

        DB::transaction(function () use (
            $request,
            $cart,
            $customer,
            $sessionKey
        ) {
            $subtotal = $this->subtotal($cart);

            $abandonedCart = AbandonedCart::query()
                ->updateOrCreate(
                    ['session_key' => $sessionKey],
                    [
                        'user_id' => $request->user()?->id,
                        'customer_name' =>
                            $customer['name'] ?? null,
                        'customer_phone' =>
                            $customer['phone'] ?? null,
                        'customer_email' =>
                            $customer['email'] ?? null,
                        'subtotal' => $subtotal,
                        'total' => $subtotal,
                        'status' => empty($cart)
                            ? 'expired'
                            : 'active',
                        'last_activity_at' => now(),
                        'abandoned_at' => null,
                        'recovered_at' => null,
                    ]
                );

            $variantIds = [];

            foreach ($cart as $item) {
                $variantId = (int)
                    ($item['product_variant_id'] ?? 0);
                $quantity = (int)
                    ($item['quantity'] ?? 0);

                if ($variantId <= 0 || $quantity <= 0) {
                    continue;
                }

                $variantIds[] = $variantId;

                $abandonedCart->items()->updateOrCreate(
                    ['product_variant_id' => $variantId],
                    [
                        'quantity' => $quantity,
                        'unit_price' => round(
                            (float) ($item['price'] ?? 0),
                            3
                        ),
                    ]
                );
            }

            $abandonedCart->items()
                ->when(
                    $variantIds !== [],
                    fn ($query) =>
                        $query->whereNotIn(
                            'product_variant_id',
                            $variantIds
                        ),
                    fn ($query) => $query
                )
                ->delete();
        });
    }

    public function markRecovered(
        Request $request
    ): void {
        if (! Schema::hasTable('abandoned_carts')) {
            return;
        }

        AbandonedCart::query()
            ->where(
                'session_key',
                $request->session()->getId()
            )
            ->update([
                'status' => 'recovered',
                'recovered_at' => now(),
                'last_activity_at' => now(),
            ]);
    }
}
