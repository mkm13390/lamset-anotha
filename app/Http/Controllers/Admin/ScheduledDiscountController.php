<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ScheduledDiscountController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim(
            (string) $request->query('q', '')
        );

        $products = Product::query()
            ->with([
                'variants' =>
                    fn ($query) =>
                        $query->orderBy('id'),
            ])
            ->when(
                $search !== '',
                function ($query) use ($search) {
                    $query->where(
                        function ($q) use ($search) {
                            $q
                                ->where(
                                    'name_ar',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhere(
                                    'name_en',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhere(
                                    'sku',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhereHas(
                                    'variants',
                                    function ($vq) use ($search) {
                                        $vq
                                            ->where(
                                                'sku',
                                                'like',
                                                "%{$search}%"
                                            )
                                            ->orWhere(
                                                'color_name_ar',
                                                'like',
                                                "%{$search}%"
                                            )
                                            ->orWhere(
                                                'size',
                                                'like',
                                                "%{$search}%"
                                            );
                                    }
                                );
                        }
                    );
                }
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $allProducts = Product::query()->orderBy('name_ar')->get(['id', 'name_ar']);
        $allVariants = ProductVariant::query()->with('product:id,name_ar')->where('is_active', true)->orderBy('sku')->get(['id','product_id','sku','color_name_ar','size']);

        return view(
            'admin.products.discounts',
            compact('products', 'search', 'allProducts', 'allVariants')
        );
    }

    public function store(
        Request $request
    ): RedirectResponse {
        foreach (['excluded_product_ids' => 'excluded_product_ids_text', 'excluded_variant_ids' => 'excluded_variant_ids_text'] as $target => $source) {
            if ($request->filled($source)) {
                $request->merge([$target => array_values(array_filter(array_map('intval', preg_split('/[,\s]+/', (string) $request->input($source)))))]);
            }
        }
        $validated = $request->validate([
            'scope' => ['nullable', 'in:product,store'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'excluded_product_ids' => ['nullable', 'array'],
            'excluded_product_ids.*' => ['integer', 'exists:products,id'],
            'excluded_variant_ids' => ['nullable', 'array'],
            'excluded_variant_ids.*' => ['integer', 'exists:product_variants,id'],

            'variant_ids' => [
                'nullable',
                'array',
            ],

            'variant_ids.*' => [
                'integer',
                'exists:product_variants,id',
            ],

            'mode' => [
                'required',
                'in:fixed,percent,clear',
            ],

            'value' => [
                'nullable',
                'numeric',
                'gt:0',
            ],

            'starts_at' => [
                'nullable',
                'date',
            ],

            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],
        ]);

        if (
            $validated['mode'] !== 'clear'
            && empty($validated['value'])
        ) {
            throw ValidationException::withMessages([
                'value' =>
                    'أدخل سعر التخفيض أو نسبة الخصم.',
            ]);
        }

        if (
            $validated['mode'] === 'percent'
            && (float) $validated['value'] >= 100
        ) {
            throw ValidationException::withMessages([
                'value' =>
                    'نسبة الخصم يجب أن تكون أقل من 100%.',
            ]);
        }

        DB::transaction(
            function () use ($validated) {

                $scope = $validated['scope'] ?? 'product';
                if ($scope === 'product' && empty($validated['product_id'])) {
                    throw ValidationException::withMessages(['product_id' => 'اختر المنتج المطلوب تخفيضه.']);
                }
                $query = ProductVariant::query()->with('product:id,price')->where('is_active', true)->lockForUpdate();
                if ($scope === 'product') {
                    $query->where('product_id', (int) $validated['product_id']);
                } else {
                    if (!empty($validated['excluded_product_ids'])) {
                        $query->whereNotIn('product_id', array_map('intval', $validated['excluded_product_ids']));
                    }
                    if (!empty($validated['excluded_variant_ids'])) {
                        $query->whereNotIn('id', array_map('intval', $validated['excluded_variant_ids']));
                    }
                }

                if (
                    $scope === 'product' && ! empty($validated['variant_ids'])
                ) {
                    $query->whereIn(
                        'id',
                        array_map(
                            'intval',
                            $validated['variant_ids']
                        )
                    );
                }

                $variants = $query->get();

                if ($variants->isEmpty()) {
                    throw ValidationException::withMessages([
                        'variant_ids' =>
                            'لا توجد خيارات لتطبيق التخفيض عليها.',
                    ]);
                }

                foreach ($variants as $variant) {

                    if (
                        $validated['mode']
                        === 'clear'
                    ) {
                        $variant->sale_price = null;
                        $variant->sale_starts_at = null;
                        $variant->sale_ends_at = null;
                        $variant->save();

                        continue;
                    }

                    $base = $variant->getRawOriginal('price');
                    $base = $base === null
                        ? (float) ($variant->product?->price ?? 0)
                        : (float) $base;

                    if ($base <= 0) {
                        throw ValidationException::withMessages([
                            'value' =>
                                'يوجد خيار بدون سعر أساسي صالح.',
                        ]);
                    }

                    if (
                        $validated['mode'] === 'fixed'
                    ) {
                        $sale = round(
                            $scope === 'store'
                                ? $base - (float) $validated['value']
                                : (float) $validated['value'],
                            3
                        );
                    } else {
                        $sale = round(
                            $base
                            * (
                                1
                                - (
                                    (float)
                                    $validated['value']
                                    / 100
                                )
                            ),
                            3
                        );
                    }

                    if (
                        $sale <= 0
                        || $sale >= $base
                    ) {
                        throw ValidationException::withMessages([
                            'value' =>
                                'قيمة التخفيض يجب أن تنتج سعراً أقل من السعر الأساسي وأكبر من صفر.',
                        ]);
                    }

                    $variant->sale_price =
                        $sale;

                    $variant->sale_starts_at =
                        $validated['starts_at']
                        ?? null;

                    $variant->sale_ends_at =
                        $validated['ends_at']
                        ?? null;

                    $variant->save();
                }
            }
        );

        return back()->with(
            'success',
            $validated['mode'] === 'clear'
                ? 'تم إلغاء التخفيض المجدول.'
                : 'تم حفظ التخفيض وربطه تلقائيًا بجميع قنوات البيع.'
        );
    }
}
