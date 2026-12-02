<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\ProductVariantStock;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductMaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('search', ''));

        $products = Product::query()
            ->with(['images', 'variants'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name_ar', 'like', "%{$search}%")
                        ->orWhere('name_en', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhereHas('variants', function ($vq) use ($search) {
                            $vq->where('sku', 'like', "%{$search}%")
                                ->orWhere('color_name_ar', 'like', "%{$search}%")
                                ->orWhere('color_name_en', 'like', "%{$search}%")
                                ->orWhere('size', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('id')
            ->paginate(24)
            ->withQueryString();

        return view('admin.products.manage', compact('products', 'search'));
    }

    public function edit(Product $product): View
    {
        $product->load([
            'images',
            'variants' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
        ]);

        $categories = Category::query()->orderBy('name_ar')->get();
        $warehouses = Warehouse::query()->where('is_active', true)
            ->orderByDesc('is_default')->orderBy('name')->get();

        $stocksByVariant = ProductVariantStock::query()
            ->whereIn('product_variant_id', $product->variants->pluck('id'))
            ->get()
            ->groupBy('product_variant_id');

        return view('admin.products.edit', compact(
            'product', 'categories', 'warehouses', 'stocksByVariant'
        ));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_new' => ['nullable', 'boolean'],
            'variants' => ['nullable', 'array'],
            'variants.*.sku' => ['nullable', 'string', 'max:120'],
            'variants.*.color_name_ar' => ['nullable', 'string', 'max:120'],
            'variants.*.color_name_en' => ['nullable', 'string', 'max:120'],
            'variants.*.color_code' => ['nullable', 'string', 'max:20'],
            'variants.*.size' => ['nullable', 'string', 'max:80'],
            'variants.*.price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.is_active' => ['nullable', 'boolean'],
            'stocks' => ['nullable', 'array'],
            'stocks.*.*' => ['nullable', 'integer', 'min:0'],
            'gallery.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'variant_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
            'primary_image_id' => ['nullable', 'integer'],
        ]);

        DB::transaction(function () use ($request, $validated, $product) {
            $product = Product::query()->lockForUpdate()->findOrFail($product->id);

            $this->setIfColumn($product, 'name_ar', $validated['name_ar']);
            $this->setIfColumn($product, 'name_en', $validated['name_en'] ?? null);
            $this->setIfColumn($product, 'sku', $validated['sku'] ?? null);
            $this->setIfColumn($product, 'category_id', $validated['category_id'] ?? null);
            $this->setIfColumn($product, 'description_ar', $validated['description_ar'] ?? null);
            $this->setIfColumn($product, 'description_en', $validated['description_en'] ?? null);
            $this->setIfColumn($product, 'price', $validated['price'] ?? null);
            $this->setIfColumn($product, 'compare_price', $validated['compare_price'] ?? null);
            $this->setIfColumn($product, 'cost_price', $validated['cost_price'] ?? null);
            $this->setIfColumn($product, 'sort_order', $validated['sort_order'] ?? 0);
            $this->setIfColumn($product, 'is_active', $request->boolean('is_active'));
            $this->setIfColumn($product, 'is_featured', $request->boolean('is_featured'));
            $this->setIfColumn($product, 'is_new', $request->boolean('is_new'));
            $product->save();

            foreach (($validated['variants'] ?? []) as $variantId => $data) {
                $variant = ProductVariant::query()
                    ->where('product_id', $product->id)
                    ->whereKey((int) $variantId)
                    ->lockForUpdate()
                    ->first();

                if (! $variant) {
                    continue;
                }

                $sku = trim((string) ($data['sku'] ?? ''));
                if ($sku !== '') {
                    $duplicate = ProductVariant::query()
                        ->where('sku', $sku)
                        ->where('id', '!=', $variant->id)
                        ->exists();
                    if ($duplicate) {
                        throw ValidationException::withMessages([
                            "variants.{$variantId}.sku" => "SKU {$sku} مستخدم في خيار آخر.",
                        ]);
                    }
                }

                $variant->sku = $sku !== '' ? $sku : $variant->sku;
                $variant->color_name_ar = $this->nullable($data['color_name_ar'] ?? null);
                $variant->color_name_en = $this->nullable($data['color_name_en'] ?? null);
                $variant->color_code = $this->nullable($data['color_code'] ?? null);
                $variant->size = $this->nullable($data['size'] ?? null);
                $variant->price = ($data['price'] ?? '') === '' ? null : (float) $data['price'];
                $variant->is_active = ! empty($data['is_active']);

                if ($request->hasFile("variant_images.{$variantId}")) {
                    $variant->image = $request->file("variant_images.{$variantId}")
                        ->store('products/variants', 'public');
                }

                $variant->save();

                foreach (($validated['stocks'][$variantId] ?? []) as $warehouseId => $newQty) {
                    $warehouseId = (int) $warehouseId;
                    $newQty = (int) $newQty;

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

                    $lockedQty = (int) $stock->reserved_quantity
                        + (int) $stock->damaged_quantity
                        + (int) $stock->sample_quantity;

                    if ($newQty < $lockedQty) {
                        throw ValidationException::withMessages([
                            "stocks.{$variantId}.{$warehouseId}" =>
                                'لا يمكن جعل إجمالي المخزون أقل من المحجوز + التالف + العينات.',
                        ]);
                    }

                    $before = (int) $stock->quantity;
                    if ($before !== $newQty) {
                        $stock->update(['quantity' => $newQty]);

                        StockMovement::create([
                            'product_variant_id' => $variant->id,
                            'type' => $newQty > $before ? 'adjustment_in' : 'adjustment_out',
                            'quantity' => abs($newQty - $before),
                            'quantity_before' => $before,
                            'quantity_after' => $newQty,
                            'unit_cost' => $product->cost_price ?? null,
                            'reference' => 'PRODUCT-EDIT-' . $product->id,
                            'notes' => 'تعديل مخزون من شاشة تعديل المنتج - مخزن #' . $warehouseId,
                            'user_id' => auth()->id(),
                        ]);
                    }
                }

                $this->syncVariantAvailableStock($variant->id);
            }

            $primaryColumn = $this->primaryColumn();

            $deleteIds = array_map('intval', $validated['delete_images'] ?? []);
            if ($deleteIds) {
                $images = ProductImage::query()
                    ->where('product_id', $product->id)
                    ->whereIn('id', $deleteIds)
                    ->get();
                foreach ($images as $image) {
                    if ($image->image && ! str_starts_with($image->image, 'http')) {
                        Storage::disk('public')->delete($image->image);
                    }
                    $image->delete();
                }
            }

            if ($request->hasFile('gallery')) {
                $sort = (int) ProductImage::query()
                    ->where('product_id', $product->id)
                    ->max('sort_order');

                foreach ($request->file('gallery') as $file) {
                    if (! $file) {
                        continue;
                    }
                    $image = new ProductImage();
                    $image->product_id = $product->id;
                    $image->image = $file->store('products/gallery', 'public');
                    if (Schema::hasColumn('product_images', 'sort_order')) {
                        $image->sort_order = ++$sort;
                    }
                    if ($primaryColumn) {
                        $image->{$primaryColumn} = false;
                    }
                    $image->save();
                }
            }

            if ($primaryColumn) {
                $primaryId = (int) ($validated['primary_image_id'] ?? 0);
                if ($primaryId > 0 && ProductImage::query()
                    ->where('product_id', $product->id)->whereKey($primaryId)->exists()) {
                    ProductImage::query()->where('product_id', $product->id)
                        ->update([$primaryColumn => false]);
                    ProductImage::query()->whereKey($primaryId)
                        ->update([$primaryColumn => true]);
                } elseif (! ProductImage::query()->where('product_id', $product->id)
                    ->where($primaryColumn, true)->exists()) {
                    $first = ProductImage::query()->where('product_id', $product->id)
                        ->orderBy('id')->first();
                    if ($first) {
                        $first->{$primaryColumn} = true;
                        $first->save();
                    }
                }
            }
        });

        return redirect()->route('admin.products.manage')
            ->with('success', 'تم تحديث المنتج بنجاح.');
    }

    private function syncVariantAvailableStock(int $variantId): void
    {
        $available = ProductVariantStock::query()
            ->where('product_variant_id', $variantId)
            ->get()
            ->sum(fn ($stock) => max(
                (int) $stock->quantity
                - (int) $stock->reserved_quantity
                - (int) $stock->damaged_quantity
                - (int) $stock->sample_quantity,
                0
            ));

        ProductVariant::query()->whereKey($variantId)
            ->update(['stock_quantity' => $available]);
    }

    private function setIfColumn(Product $product, string $column, mixed $value): void
    {
        if (Schema::hasColumn('products', $column)) {
            $product->{$column} = $value;
        }
    }

    private function primaryColumn(): ?string
    {
        if (Schema::hasColumn('product_images', 'is_primary')) {
            return 'is_primary';
        }
        if (Schema::hasColumn('product_images', 'primary')) {
            return 'primary';
        }
        return null;
    }

    private function nullable(mixed $value): ?string
    {
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }
}
