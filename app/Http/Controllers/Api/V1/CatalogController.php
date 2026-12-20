<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Read-only public catalog API for the mobile apps (v1).
 * Never exposes cost price, exact stock counts, supplier data or anything about customers.
 */
class CatalogController extends Controller
{
    private function money($v): ?string
    {
        return $v === null ? null : number_format((float) $v, 3, '.', '');
    }

    private function img(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return str_starts_with($path, 'http') ? $path : asset('storage/' . ltrim($path, '/'));
    }

    private function card(Product $p): array
    {
        $variants = $p->variants->where('is_active', true);
        $prices = $variants->map(fn ($v) => $v->price ?? $p->price)->filter(fn ($x) => $x !== null);
        $price = $prices->isNotEmpty() ? $prices->min() : (float) $p->price;
        $onSale = $variants->contains(fn ($v) => $v->is_on_sale);
        $base = $variants->map(fn ($v) => $v->base_price ?? (float) $p->price)->max() ?? (float) $p->price;

        $primary = $p->images->firstWhere('is_primary', true) ?? $p->images->first();
        $image = $primary?->image ?? $variants->first()?->image;

        return [
            'id' => $p->id,
            'name_ar' => $p->name_ar,
            'name_en' => $p->name_en,
            'category' => $p->category ? ['id' => $p->category->id, 'name_ar' => $p->category->name_ar, 'name_en' => $p->category->name_en] : null,
            'price' => $this->money($price),
            'was_price' => $onSale ? $this->money($base) : null,
            'on_sale' => $onSale,
            'is_new' => (bool) $p->is_new,
            'in_stock' => $variants->contains(fn ($v) => (int) $v->stock_quantity > 0),
            'image' => $this->img($image),
        ];
    }

    private function base()
    {
        return Product::query()->where('is_active', true)->with(['images', 'category', 'variants']);
    }

    public function home(): JsonResponse
    {
        $new = $this->base()->newArrivals()->orderByRaw('COALESCE(published_at, created_at) DESC')->limit(10)->get();
        $featured = $this->base()->where('is_featured', true)->orderBy('sort_order')->limit(10)->get();
        $best = $this->base()->where('is_best_seller', true)->orderBy('sort_order')->limit(10)->get();

        return response()->json([
            'ok' => true,
            'new_arrival_days' => Product::newArrivalsDays(),
            'categories' => $this->categoryList(),
            'new_arrivals' => $new->map(fn ($p) => $this->card($p))->values(),
            'featured' => $featured->map(fn ($p) => $this->card($p))->values(),
            'best_sellers' => $best->map(fn ($p) => $this->card($p))->values(),
        ]);
    }

    private function categoryList()
    {
        return Category::query()->where('is_active', true)->orderBy('sort_order')->get()->map(fn ($c) => [
            'id' => $c->id,
            'name_ar' => $c->name_ar,
            'name_en' => $c->name_en,
            'image' => $this->img($c->image),
        ])->values();
    }

    public function categories(): JsonResponse
    {
        return response()->json(['ok' => true, 'categories' => $this->categoryList()]);
    }

    public function products(Request $request): JsonResponse
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'integer', 'min:1'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc'],
            'on_sale' => ['nullable', 'boolean'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:40'],
        ]);

        $q = $this->base();
        $search = trim((string) $request->query('q', ''));

        if ($search !== '') {
            $q->where(function ($b) use ($search) {
                $b->where('name_ar', 'like', '%' . $search . '%')
                    ->orWhere('name_en', 'like', '%' . $search . '%')
                    ->orWhereHas('variants', fn ($v) => $v->where('sku', 'like', '%' . $search . '%')
                        ->orWhere('color_name_ar', 'like', '%' . $search . '%')
                        ->orWhere('color_name_en', 'like', '%' . $search . '%'));
            });
        }

        if ($request->filled('category')) {
            $q->where('category_id', (int) $request->query('category'));
        }

        if ($request->boolean('on_sale')) {
            $q->whereHas('variants', function ($v) {
                $v->where('is_active', true)->whereNotNull('sale_price')->where('sale_price', '>', 0)
                    ->where(fn ($d) => $d->whereNull('sale_starts_at')->orWhere('sale_starts_at', '<=', now()))
                    ->where(fn ($d) => $d->whereNull('sale_ends_at')->orWhere('sale_ends_at', '>=', now()));
            });
        }

        match ($request->query('sort')) {
            'price_asc' => $q->orderBy('price'),
            'price_desc' => $q->orderByDesc('price'),
            default => $q->orderByRaw('COALESCE(published_at, created_at) DESC'),
        };

        $page = $q->paginate((int) ($request->query('per_page') ?: 20));

        return response()->json([
            'ok' => true,
            'products' => collect($page->items())->map(fn ($p) => $this->card($p))->values(),
            'page' => $page->currentPage(),
            'last_page' => $page->lastPage(),
            'total' => $page->total(),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $p = $this->base()->whereKey($id)->first();

        if (!$p) {
            return response()->json(['ok' => false, 'message' => 'not_found'], 404);
        }

        $card = $this->card($p);
        $variants = $p->variants->where('is_active', true)->sortBy('sort_order')->values();

        return response()->json([
            'ok' => true,
            'product' => $card + [
                'description_ar' => $p->description_ar,
                'description_en' => $p->description_en,
                'images' => $p->images->sortBy('sort_order')->map(fn ($i) => [
                    'url' => $this->img($i->image),
                    'variant_id' => $i->product_variant_id,
                ])->values(),
                'variants' => $variants->map(fn ($v) => [
                    'id' => $v->id,
                    'sku' => $v->sku,
                    'color_ar' => $v->color_name_ar,
                    'color_en' => $v->color_name_en,
                    'color_code' => $v->color_code,
                    'size' => $v->size,
                    'price' => $this->money($v->price ?? $p->price),
                    'was_price' => $v->is_on_sale ? $this->money($v->base_price) : null,
                    'in_stock' => (int) $v->stock_quantity > 0,
                    'low_stock' => (int) $v->stock_quantity > 0 && (int) $v->stock_quantity <= 3,
                    'image' => $this->img($v->image),
                ])->values(),
            ],
        ]);
    }
}
