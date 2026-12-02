<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $products = Product::query()
            ->with(['category', 'variants'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name_ar', 'like', "%{$search}%")
                        ->orWhere('name_en', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhereHas('variants', fn ($v) => $v->where('sku', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $categories = Category::query()->orderBy('sort_order')->orderBy('name_ar')->get();

        return view('admin.catalog.products', compact('products', 'categories', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_new' => ['nullable', 'boolean'],
            'is_best_seller' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            $slugBase = Str::slug($validated['name_en'] ?: $validated['name_ar']) ?: 'product';
            $slug = $slugBase;
            $i = 2;
            while (Product::query()->where('slug', $slug)->exists()) {
                $slug = $slugBase.'-'.$i++;
            }

            $product = Product::create([
                ...$validated,
                'slug' => $slug,
                'is_active' => (bool) ($validated['is_active'] ?? true),
                'is_featured' => (bool) ($validated['is_featured'] ?? false),
                'is_new' => (bool) ($validated['is_new'] ?? false),
                'is_best_seller' => (bool) ($validated['is_best_seller'] ?? false),
            ]);

            $variantSku = $validated['sku'] ?: 'LA-'.$product->id.'-001';
            if (ProductVariant::query()->where('sku', $variantSku)->exists()) {
                $variantSku = 'LA-'.$product->id.'-'.strtoupper(Str::random(5));
            }

            ProductVariant::create([
                'product_id' => $product->id,
                'sku' => $variantSku,
                'price' => $validated['price'],
                'stock_quantity' => (int) ($validated['stock_quantity'] ?? 0),
                'is_active' => true,
            ]);
        });

        return back()->with('success', 'تمت إضافة المنتج بنجاح.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($product->id)],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_new' => ['nullable', 'boolean'],
            'is_best_seller' => ['nullable', 'boolean'],
        ]);

        $product->update([
            ...$validated,
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'is_new' => (bool) ($validated['is_new'] ?? false),
            'is_best_seller' => (bool) ($validated['is_best_seller'] ?? false),
        ]);

        return back()->with('success', 'تم تحديث المنتج.');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);
        return back()->with('success', 'تم تحديث حالة المنتج.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return back()->with('success', 'تم حذف المنتج.');
    }
}
