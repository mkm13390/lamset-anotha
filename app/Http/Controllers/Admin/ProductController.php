<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\Warehouse;
use App\Services\InventoryStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function create()
    {
        $categories = Category::query()
            ->orderBy('sort_order')
            ->orderBy('name_ar')
            ->get();

        $warehouses = Warehouse::query()
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        // جهّزي بيانات بسيطة للواجهة لتجنّب أي مشاكل Blade/JSON.
        $warehouseOptions = $warehouses->map(function ($warehouse) {
            return [
                'id' => (int) $warehouse->id,
                'name' => (string) $warehouse->name,
                'is_default' => (bool) $warehouse->is_default,
            ];
        })->values()->all();

        return view('admin.products.create', compact(
            'categories',
            'warehouses',
            'warehouseOptions'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'new_category_ar' => ['nullable', 'string', 'max:150'],
            'new_category_en' => ['nullable', 'string', 'max:150'],
            'description_ar' => ['nullable', 'string', 'max:10000'],
            'description_en' => ['nullable', 'string', 'max:10000'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'option_type' => ['required', 'in:simple,colors,sizes,color_size'],
            'simple_stock' => ['nullable', 'integer', 'min:0'],
            'simple_variant_sku' => ['nullable', 'string', 'max:100'],
            'variants_json' => ['nullable', 'string'],
            'warehouse_stocks_json' => ['nullable', 'string'],
            'primary_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'gallery_images' => ['nullable', 'array', 'max:10'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'color_images' => ['nullable', 'array'],
            'color_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ]);

        $optionType = $validated['option_type'];
        $payload = $this->decodeVariantPayload($validated['variants_json'] ?? null);
        $warehousePayload = $this->decodeWarehousePayload($validated['warehouse_stocks_json'] ?? null);

        if ($optionType !== 'simple' && empty($payload['variants'])) {
            throw ValidationException::withMessages([
                'variants_json' => 'أضيفي لونًا أو مقاسًا واحدًا على الأقل قبل حفظ المنتج.',
            ]);
        }

        $createdFiles = [];

        try {
            $product = DB::transaction(function () use (
                $request,
                $validated,
                $optionType,
                $payload,
                $warehousePayload,
                &$createdFiles
            ) {
                $categoryId = $validated['category_id'] ?? null;

                if (!empty($validated['new_category_ar'])) {
                    $category = Category::query()
                        ->where('name_ar', trim($validated['new_category_ar']))
                        ->first();

                    if (!$category) {
                        $category = new Category();
                        $category->name_ar = trim($validated['new_category_ar']);
                        $category->name_en = $this->nullable($validated['new_category_en'] ?? null);
                        $category->slug = $this->uniqueSlug(
                            Category::class,
                            $category->name_en ?: $category->name_ar,
                            'category'
                        );
                        $category->is_active = true;
                        $category->sort_order = 0;
                        $category->save();
                    }

                    $categoryId = $category->id;
                }

                $sku = $this->uniqueProductSku($validated['sku'] ?? null, $validated['name_en'] ?: $validated['name_ar']);

                $product = new Product();
                $product->category_id = $categoryId;
                $product->name_ar = trim($validated['name_ar']);
                $product->name_en = $this->nullable($validated['name_en'] ?? null);
                $product->slug = $this->uniqueSlug(
                    Product::class,
                    $product->name_en ?: $product->name_ar,
                    'product'
                );
                $product->sku = $sku;
                $product->description_ar = $this->nullable($validated['description_ar'] ?? null);
                $product->description_en = $this->nullable($validated['description_en'] ?? null);
                $product->price = (float) $validated['price'];
                $product->compare_price = $this->numberOrNull($validated['compare_price'] ?? null);
                $product->cost_price = $this->numberOrNull($validated['cost_price'] ?? null);
                $product->is_active = $request->boolean('is_active', true);
                $product->is_featured = $request->boolean('is_featured');
                $product->is_new = $request->boolean('is_new');
                $product->is_best_seller = $request->boolean('is_best_seller');
                $product->sort_order = max(0, (int) $request->input('sort_order', 0));
                $product->save();

                $folder = 'products/manual/' . Str::slug($product->sku, '-');

                $primaryPath = null;
                if ($request->hasFile('primary_image')) {
                    $primaryPath = $request->file('primary_image')->store($folder, 'public');
                    $createdFiles[] = $primaryPath;

                    ProductImage::create([
                        'product_id' => $product->id,
                        'product_variant_id' => null,
                        'image' => $primaryPath,
                        'alt_text_ar' => $product->name_ar,
                        'alt_text_en' => $product->name_en,
                        'is_primary' => true,
                        'sort_order' => 0,
                    ]);
                }

                $gallerySort = 1;
                foreach ($request->file('gallery_images', []) as $image) {
                    $path = $image->store($folder, 'public');
                    $createdFiles[] = $path;

                    ProductImage::create([
                        'product_id' => $product->id,
                        'product_variant_id' => null,
                        'image' => $path,
                        'alt_text_ar' => $product->name_ar,
                        'alt_text_en' => $product->name_en,
                        'is_primary' => $primaryPath === null && $gallerySort === 1,
                        'sort_order' => $gallerySort++,
                    ]);
                }

                $colorImagePaths = [];
                foreach ($request->file('color_images', []) as $colorId => $image) {
                    if (!$image) {
                        continue;
                    }

                    $path = $image->store($folder . '/colors', 'public');
                    $createdFiles[] = $path;
                    $colorImagePaths[(string) $colorId] = $path;
                }

                $variants = $optionType === 'simple'
                    ? [[
                        'color_id' => null,
                        'color_name_ar' => null,
                        'color_name_en' => null,
                        'color_code' => null,
                        'size' => null,
                        'sku' => $validated['simple_variant_sku'] ?? null,
                        'price' => null,
                        'stock' => max(0, (int) ($validated['simple_stock'] ?? 0)),
                        'variant_key' => 'simple',
                    ]]
                    : ($payload['variants'] ?? []);

                $inventory = app(InventoryStockService::class);
                $activeWarehouses = Warehouse::query()
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $defaultWarehouse = $activeWarehouses->firstWhere('is_default', true)
                    ?? $activeWarehouses->first();

                if (!$defaultWarehouse) {
                    throw ValidationException::withMessages([
                        'warehouse_stocks_json' => 'لا يوجد مخزن فعال. أضيفي مخزنًا أو فعّلي مخزنًا قبل حفظ المنتج.',
                    ]);
                }

                $firstVariantByColor = [];

                foreach ($variants as $index => $row) {
                    $colorId = $this->nullable($row['color_id'] ?? null);
                    $colorNameAr = $this->nullable($row['color_name_ar'] ?? null);
                    $colorNameEn = $this->nullable($row['color_name_en'] ?? null);
                    $colorCode = $this->normalizeColorCode($row['color_code'] ?? null);
                    $size = $this->nullable($row['size'] ?? null);
                    $stockQty = max(0, (int) ($row['stock'] ?? 0));
                    $variantKey = $this->nullable($row['variant_key'] ?? null)
                        ?: ('variant_' . ($index + 1));
                    $variantPrice = $this->numberOrNull($row['price'] ?? null);

                    $distribution = $warehousePayload['variants'][$variantKey] ?? [];
                    $hasDistribution = is_array($distribution)
                        && collect($distribution)->contains(fn ($value) => trim((string) $value) !== '');

                    if ($hasDistribution) {
                        $stockQty = collect($distribution)
                            ->sum(fn ($value) => max(0, (int) $value));
                    }

                    $reorderLevel = max(
                        0,
                        (int) ($warehousePayload['reorder_levels'][$variantKey] ?? 0)
                    );

                    $variantSku = $this->uniqueVariantSku(
                        $row['sku'] ?? null,
                        $product->sku,
                        $colorNameEn ?: $colorNameAr,
                        $size,
                        $index + 1
                    );

                    $variant = new ProductVariant();
                    $variant->product_id = $product->id;
                    $variant->sku = $variantSku;
                    $variant->color_name_ar = $colorNameAr;
                    $variant->color_name_en = $colorNameEn;
                    $variant->color_code = $colorCode;
                    $variant->size = $size;
                    $variant->price = $variantPrice;
                    $variant->stock_quantity = $stockQty;
                    $variant->is_active = true;
                    $variant->sort_order = $index;

                    if ($colorId && isset($colorImagePaths[$colorId])) {
                        $variant->image = $colorImagePaths[$colorId];
                    }

                    $variant->save();

                    foreach ($activeWarehouses as $warehouse) {
                        $warehouseQty = $hasDistribution
                            ? max(0, (int) ($distribution[$warehouse->id] ?? 0))
                            : ($warehouse->id === $defaultWarehouse->id ? $stockQty : 0);

                        $warehouseStock = $inventory->stockForUpdate(
                            $warehouse->id,
                            $variant->id
                        );

                        $warehouseStock->update([
                            'quantity' => $warehouseQty,
                            'reorder_level' => $reorderLevel,
                            'reorder_quantity' => $reorderLevel > 0
                                ? max($reorderLevel * 2, 1)
                                : 0,
                        ]);
                    }

                    $inventory->syncVariant($variant->id);

                    if ($stockQty > 0) {
                        StockMovement::create([
                            'product_variant_id' => $variant->id,
                            'type' => 'stock_in',
                            'quantity' => $stockQty,
                            'quantity_before' => 0,
                            'quantity_after' => $stockQty,
                            'unit_cost' => $product->cost_price,
                            'reference' => 'MANUAL-' . $product->sku,
                            'notes' => $hasDistribution
                                ? 'رصيد افتتاحي موزع على المخازن عند إضافة المنتج يدويًا.'
                                : 'رصيد افتتاحي في المخزن الافتراضي عند إضافة المنتج يدويًا.',
                            'user_id' => auth()->id(),
                        ]);
                    }

                    if ($colorId && isset($colorImagePaths[$colorId]) && !isset($firstVariantByColor[$colorId])) {
                        ProductImage::create([
                            'product_id' => $product->id,
                            'product_variant_id' => $variant->id,
                            'image' => $colorImagePaths[$colorId],
                            'alt_text_ar' => trim($product->name_ar . ' ' . ($colorNameAr ?? '')),
                            'alt_text_en' => trim(($product->name_en ?? '') . ' ' . ($colorNameEn ?? '')),
                            'is_primary' => !$product->images()->exists(),
                            'sort_order' => $gallerySort++,
                        ]);

                        $firstVariantByColor[$colorId] = $variant->id;
                    }
                }

                return $product;
            });

            return redirect()
                ->route('admin.products.create')
                ->with('success', 'تمت إضافة المنتج يدويًا بنجاح: ' . $product->name_ar);
        } catch (\Throwable $e) {
            foreach ($createdFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }
    }

    private function decodeVariantPayload(?string $json): array
    {
        if (!$json) {
            return ['variants' => []];
        }

        $decoded = json_decode($json, true);

        if (!is_array($decoded)) {
            throw ValidationException::withMessages([
                'variants_json' => 'تعذر قراءة خيارات المنتج. أعيدي فتح الصفحة وحاولي مرة أخرى.',
            ]);
        }

        return $decoded;
    }


    private function decodeWarehousePayload(?string $json): array
    {
        if (!$json) {
            return ['variants' => [], 'reorder_levels' => []];
        }

        $decoded = json_decode($json, true);

        if (!is_array($decoded)) {
            throw ValidationException::withMessages([
                'warehouse_stocks_json' => 'تعذر قراءة توزيع المخزون على المخازن.',
            ]);
        }

        return [
            'variants' => is_array($decoded['variants'] ?? null)
                ? $decoded['variants']
                : [],
            'reorder_levels' => is_array($decoded['reorder_levels'] ?? null)
                ? $decoded['reorder_levels']
                : [],
        ];
    }

    private function uniqueProductSku(?string $requested, string $name): string
    {
        $candidate = $this->normalizeSku($requested);

        if ($candidate && !Product::where('sku', $candidate)->exists()) {
            return $candidate;
        }

        $base = Str::upper(Str::slug($name, '-'));
        $base = $base !== '' ? Str::limit($base, 60, '') : 'PRD';

        do {
            $candidate = $base . '-' . Str::upper(Str::random(6));
        } while (Product::where('sku', $candidate)->exists());

        return $candidate;
    }

    private function uniqueVariantSku(
        mixed $requested,
        string $productSku,
        ?string $color,
        ?string $size,
        int $number
    ): string {
        $candidate = $this->normalizeSku($requested);

        if ($candidate) {
            if (ProductVariant::where('sku', $candidate)->exists()) {
                throw ValidationException::withMessages([
                    'variants_json' => "رمز الخيار {$candidate} مستخدم مسبقًا.",
                ]);
            }

            return $candidate;
        }

        $parts = array_filter([
            $productSku,
            $color ? Str::slug($color, '-') : null,
            $size ? Str::slug($size, '-') : null,
        ]);

        $base = Str::upper(implode('-', $parts));

        if ($base === '' || $base === $productSku) {
            $base = $productSku . '-BASE';
        }

        $candidate = $base;
        $counter = 1;

        while (ProductVariant::where('sku', $candidate)->exists()) {
            $candidate = $base . '-' . $counter++;
        }

        return $candidate;
    }

    private function uniqueSlug(string $modelClass, string $value, string $fallback): string
    {
        $base = Str::slug($value);
        $base = $base !== '' ? $base : $fallback . '-' . Str::lower(Str::random(6));

        $slug = $base;
        $counter = 1;

        while ($modelClass::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function normalizeSku(mixed $value): ?string
    {
        $value = $this->nullable($value);

        if (!$value) {
            return null;
        }

        $value = Str::upper(preg_replace('/\s+/', '-', $value));

        return preg_replace('/[^A-Z0-9\-_\.]/', '', $value) ?: null;
    }

    private function normalizeColorCode(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        if ($value === '') {
            return null;
        }

        if (!str_starts_with($value, '#')) {
            $value = '#' . $value;
        }

        return preg_match('/^#[0-9A-Fa-f]{6}$/', $value) ? strtoupper($value) : null;
    }

    private function nullable(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function numberOrNull(mixed $value): ?float
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $value = str_replace(',', '', (string) $value);

        return is_numeric($value) ? (float) $value : null;
    }

    public function destroy($product)
    {
        $product = \App\Models\Product::findOrFail($product);

        if (method_exists($product, 'variants')) {
            foreach ($product->variants as $variant) {
                $variant->delete();
            }
        }

        $product->delete();

        return back()->with('success', 'تم حذف المنتج بنجاح');
    }

}
