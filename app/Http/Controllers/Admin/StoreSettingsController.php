<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StoreSettingsController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'settings' => $this->currentSettings(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $currencies = array_keys(config('storefront.currencies', ['OMR' => []]));

        $validated = $request->validate([
            'brand.name_ar' => ['required', 'string', 'max:120'],
            'brand.name_en' => ['nullable', 'string', 'max:120'],
            'brand.whatsapp' => ['nullable', 'string', 'max:30'],
            'brand.instagram' => ['nullable', 'string', 'max:150'],
            'brand.snapchat' => ['nullable', 'url:https', 'max:500'],
            'brand.facebook' => ['nullable', 'url:https', 'max:500'],
            'legal.business_name' => ['nullable', 'string', 'max:180'],
            'legal.commercial_registration' => ['nullable', 'string', 'max:120'],
            'legal.license_number' => ['nullable', 'string', 'max:120'],
            'storefront.default_language' => ['required', Rule::in(['ar', 'en'])],
            'storefront.default_theme' => ['required', Rule::in(['dark', 'light', 'oman', 'gold'])],
            'storefront.default_currency' => ['required', Rule::in($currencies)],
            'storefront.national_day_enabled' => ['nullable', 'boolean'],
            'storefront.national_day_discount_enabled' => ['nullable', 'boolean'],
            'storefront.national_day_discount_percent' => ['nullable', 'integer', 'min:1', 'max:90'],
            'storefront.assistant_enabled' => ['nullable', 'boolean'],
            'storefront.enable_guest_checkout' => ['nullable', 'boolean'],
            'storefront.enable_product_reservations' => ['nullable', 'boolean'],
            'storefront.enable_buy_now' => ['nullable', 'boolean'],
            'storefront.enable_mini_cart' => ['nullable', 'boolean'],
            'storefront.enable_recently_viewed' => ['nullable', 'boolean'],
            'storefront.enable_shop_the_look' => ['nullable', 'boolean'],
            'storefront.enable_gift_finder' => ['nullable', 'boolean'],
            'storefront.new_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'storefront.occasions' => ['nullable', 'array', 'max:5'],
            'storefront.occasions.*.name' => ['nullable', 'string', 'max:60'],
            'storefront.occasions.*.theme' => ['nullable', 'string', 'max:30'],
            'storefront.occasions.*.from' => ['nullable', 'date'],
            'storefront.occasions.*.to' => ['nullable', 'date'],
        ]);

        foreach ([
            'national_day_enabled',
            'national_day_discount_enabled',
            'assistant_enabled',
            'enable_guest_checkout',
            'enable_buy_now',
            'enable_product_reservations',
            'enable_mini_cart',
            'enable_recently_viewed',
            'enable_shop_the_look',
            'enable_gift_finder',
        ] as $flag) {
            $validated['storefront'][$flag] = $request->boolean("storefront.$flag");
        }

        $validated['storefront']['new_days'] = (int) ($validated['storefront']['new_days'] ?? 30) ?: 30;

        $allowed = [
            'brand' => Arr::only($validated['brand'] ?? [], [
                'name_ar', 'name_en', 'whatsapp', 'instagram', 'snapchat', 'facebook',
            ]),
            'legal' => Arr::only($validated['legal'] ?? [], [
                'business_name', 'commercial_registration', 'license_number',
            ]),
            'storefront' => Arr::only($validated['storefront'] ?? [], [
                'default_language', 'default_theme', 'default_currency',
                'national_day_enabled', 'national_day_discount_enabled', 'national_day_discount_percent',
                'assistant_enabled', 'occasions',
            'enable_guest_checkout', 'enable_buy_now', 'enable_product_reservations', 'enable_mini_cart',
                'enable_recently_viewed', 'enable_shop_the_look', 'enable_gift_finder', 'new_days',
            ]),
        ];

        if (empty($allowed['storefront']['national_day_discount_percent'])) {
            $allowed['storefront']['national_day_discount_percent'] = (int) config('storefront.storefront.national_day_discount_percent', 15);
        }

        app(\App\Services\StoreSettings::class)->merge($allowed);

        $this->syncNationalDayCoupon(
            (bool) $allowed['storefront']['national_day_enabled'] && (bool) $allowed['storefront']['national_day_discount_enabled'],
            (int) $allowed['storefront']['national_day_discount_percent']
        );

        return back()->with('success', 'تم حفظ إعدادات المتجر بنجاح.');
    }

    /**
     * كوبون اليوم الوطني OMAN56: يُفعَّل ويُوقَف من مفتاح الإعدادات دون حذفه،
     * ويمر عبر نظام الكوبونات الحالي (الحدود، الاستخدام، الصلاحية) كأي كوبون آخر.
     */
    private function syncNationalDayCoupon(bool $enabled, int $percent): void
    {
        $coupon = \App\Models\Coupon::query()->where('code', 'OMAN56')->first();

        if (!$coupon && !$enabled) {
            return;
        }

        \App\Models\Coupon::query()->updateOrCreate(
            ['code' => 'OMAN56'],
            [
                'name' => 'خصم اليوم الوطني العُماني 56',
                'discount_type' => 'percentage',
                'discount_value' => $percent,
                'minimum_order_amount' => $coupon?->minimum_order_amount ?? 0,
                'is_active' => $enabled,
                'visibility' => 'public',
            ]
        );
    }

    private function currentSettings(): array
    {
        $path = storage_path('app/store-settings.json');
        $saved = [];

        if (File::exists($path)) {
            try {
                $saved = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException $exception) {
                report($exception);
            }
        }

        return [
            'brand' => array_replace(config('storefront.brand', []), $saved['brand'] ?? []),
            'legal' => array_replace(config('storefront.legal', []), $saved['legal'] ?? []),
            'storefront' => array_replace(config('storefront.storefront', []), $saved['storefront'] ?? []),
        ];
    }
}
