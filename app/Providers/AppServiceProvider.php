<?php

namespace App\Providers;

use App\Models\Order;
use App\Observers\OrderObserver;
use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $settingsPath = storage_path('app/store-settings.json');

        if (File::exists($settingsPath)) {
            $settings = json_decode((string) File::get($settingsPath), true);

            if (is_array($settings)) {
                foreach (['brand', 'legal', 'storefront'] as $section) {
                    foreach (($settings[$section] ?? []) as $key => $value) {
                        config()->set("storefront.$section.$key", $value);
                    }
                }
            }
        }

        if (config('storefront.storefront.default_currency') === 'ر.ع') {
            config()->set('storefront.storefront.default_currency', 'OMR');
        }
        Order::observe(OrderObserver::class);
    }
}
