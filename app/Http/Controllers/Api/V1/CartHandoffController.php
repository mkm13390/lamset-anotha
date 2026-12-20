<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Services\StorefrontCartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

/**
 * The app keeps the cart on the phone. To pay, it opens a short-lived SIGNED link in an in-app browser;
 * that link loads the same items into the website's own session cart and goes to the website checkout,
 * so order creation, stock, shipping and Thawani stay in ONE place (the existing checkout).
 */
class CartHandoffController extends Controller
{
    /** POST /api/v1/cart/handoff  {items:[{variant_id, quantity}]} */
    public function create(Request $request): JsonResponse
    {
        $v = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.variant_id' => ['required', 'integer', 'min:1'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $pairs = collect($v['items'])
            ->groupBy('variant_id')
            ->map(fn ($g, $id) => $id . ':' . $g->sum('quantity'))
            ->values()
            ->implode(',');

        $url = URL::temporarySignedRoute('app.cart.open', now()->addMinutes(30), ['i' => $pairs]);

        return response()->json(['ok' => true, 'url' => $url, 'expires_in' => 1800]);
    }

    /** GET /app-cart (signed) -> fills the session cart, then redirects to the website checkout. */
    public function open(Request $request, StorefrontCartService $cartService)
    {
        $cart = [];

        foreach (explode(',', (string) $request->query('i', '')) as $pair) {
            [$id, $qty] = array_pad(explode(':', $pair), 2, 1);
            $id = (int) $id;
            $qty = max(1, min(20, (int) $qty));

            if ($id < 1) {
                continue;
            }

            $variant = ProductVariant::with(['product.images', 'product.category'])->find($id);

            if (!$variant || !$variant->is_active || !$variant->product || !$variant->product->is_active) {
                continue;
            }

            $available = $cartService->availableStock($variant);

            if ($available <= 0) {
                continue;
            }

            $image = $variant->image;
            if (!$image) {
                $primary = $variant->product->images->firstWhere('is_primary', true) ?? $variant->product->images->first();
                $image = $primary?->image;
            }

            $cart[(string) $variant->id] = [
                'product_id' => $variant->product_id,
                'product_variant_id' => $variant->id,
                'name_ar' => $variant->product->name_ar ?? 'منتج',
                'name_en' => $variant->product->name_en ?? '',
                'sku' => $variant->sku,
                'color_name_ar' => $variant->color_name_ar,
                'color_name_en' => $variant->color_name_en,
                'size' => $variant->size,
                'price' => $variant->price !== null ? (float) $variant->price : (float) ($variant->product->price ?? 0),
                'quantity' => min($qty, $available),
                'stock_quantity' => $available,
                'image' => $image,
            ];
        }

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        session()->put('cart', $cart);

        return redirect()->route('checkout.index');
    }
}
