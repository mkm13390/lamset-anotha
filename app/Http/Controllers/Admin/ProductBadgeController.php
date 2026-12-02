<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductBadge;
use App\Models\ProductBadgeAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductBadgeController extends Controller
{
    public function index(): View
    {
        $badges = ProductBadge::query()
            ->orderByDesc('priority')
            ->orderBy('name_ar')
            ->get();

        $products = Product::query()
            ->with('variants')
            ->latest()
            ->get();

        $assignments = ProductBadgeAssignment::query()
            ->with([
                'badge',
                'product',
                'variant',
            ])
            ->latest()
            ->take(100)
            ->get();

        return view(
            'admin.product-badges.index',
            compact(
                'badges',
                'products',
                'assignments'
            )
        );
    }

    public function storeBadge(
        Request $request
    ): RedirectResponse {
        $data = $request->validate([
            'name_ar' => [
                'required',
                'string',
                'max:120',
            ],
            'name_en' => [
                'nullable',
                'string',
                'max:120',
            ],
            'icon' => [
                'nullable',
                'string',
                'max:30',
            ],
            'background_color' => [
                'required',
                'string',
                'max:20',
            ],
            'text_color' => [
                'required',
                'string',
                'max:20',
            ],
            'shape' => [
                'required',
                Rule::in([
                    'pill',
                    'rounded',
                    'square',
                    'corner',
                    'ribbon',
                    'slanted',
                    'hexagon',
                    'burst',
                    'ticket',
                    'outline',
                ]),
            ],
            'position' => [
                'required',
                Rule::in([
                    'top_right',
                    'top_left',
                    'bottom_right',
                    'bottom_left',
                ]),
            ],
            'type' => [
                'required',
                Rule::in([
                    'manual',
                    'new',
                    'sold_out',
                    'low_stock',
                    'sale',
                    'featured',
                ]),
            ],
            'threshold' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'priority' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        $data['show_on_card'] =
            $request->boolean('show_on_card');

        $data['show_on_product'] =
            $request->boolean('show_on_product');

        $data['is_active'] = true;

        ProductBadge::create($data);

        return back()->with(
            'success',
            'تم إنشاء الوسم بنجاح.'
        );
    }

    public function updateBadge(
        Request $request,
        ProductBadge $badge
    ): RedirectResponse {
        $data = $request->validate([
            'name_ar' => [
                'required',
                'string',
                'max:120',
            ],
            'name_en' => [
                'nullable',
                'string',
                'max:120',
            ],
            'icon' => [
                'nullable',
                'string',
                'max:30',
            ],
            'background_color' => [
                'required',
                'string',
                'max:20',
            ],
            'text_color' => [
                'required',
                'string',
                'max:20',
            ],
            'shape' => [
                'required',
                Rule::in([
                    'pill',
                    'rounded',
                    'square',
                    'corner',
                    'ribbon',
                    'slanted',
                    'hexagon',
                    'burst',
                    'ticket',
                    'outline',
                ]),
            ],
            'position' => [
                'required',
                Rule::in([
                    'top_right',
                    'top_left',
                    'bottom_right',
                    'bottom_left',
                ]),
            ],
            'type' => [
                'required',
                Rule::in([
                    'manual',
                    'new',
                    'sold_out',
                    'low_stock',
                    'sale',
                    'featured',
                ]),
            ],
            'threshold' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'priority' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        $data['show_on_card'] =
            $request->boolean('show_on_card');

        $data['show_on_product'] =
            $request->boolean('show_on_product');

        $badge->update($data);

        return back()->with(
            'success',
            'تم تعديل الوسم.'
        );
    }

    public function toggle(
        ProductBadge $badge
    ): RedirectResponse {
        $badge->update([
            'is_active' => ! $badge->is_active,
        ]);

        return back()->with(
            'success',
            'تم تحديث حالة الوسم.'
        );
    }

    public function assign(
        Request $request
    ): RedirectResponse {
        $data = $request->validate([
            'product_badge_id' => [
                'required',
                'exists:product_badges,id',
            ],
            'product_id' => [
                'required',
                'exists:products,id',
            ],
            'product_variant_id' => [
                'nullable',
                'exists:product_variants,id',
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

        if (! empty($data['product_variant_id'])) {
            $belongs = \App\Models\ProductVariant::query()
                ->whereKey($data['product_variant_id'])
                ->where(
                    'product_id',
                    $data['product_id']
                )
                ->exists();

            if (! $belongs) {
                return back()->withErrors([
                    'product_variant_id' =>
                        'الخيار المحدد لا يتبع هذا المنتج.',
                ]);
            }
        }

        $data['starts_at'] = $this->omanDateTimeToUtc(
            $data['starts_at'] ?? null
        );

        $data['ends_at'] = $this->omanDateTimeToUtc(
            $data['ends_at'] ?? null
        );

        ProductBadgeAssignment::create([
            ...$data,
            'is_active' => true,
        ]);

        return back()->with(
            'success',
            'تم وضع الوسم على المنتج.'
        );
    }

    public function destroyAssignment(
        ProductBadgeAssignment $assignment
    ): RedirectResponse {
        $assignment->delete();

        return back()->with(
            'success',
            'تمت إزالة الوسم من المنتج.'
        );
    }

    private function omanDateTimeToUtc(
        ?string $value
    ): ?Carbon {
        if (blank($value)) {
            return null;
        }

        return Carbon::parse(
            $value,
            'Asia/Muscat'
        )->utc();
    }
}
