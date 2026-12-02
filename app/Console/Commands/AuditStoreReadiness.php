<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ShippingRate;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AuditStoreReadiness extends Command
{
    protected $signature = 'store:audit';
    protected $description = 'Check store, checkout, POS, storage, mail, shipping and authentication readiness';

    public function handle(): int
    {
        $rows = [];
        $check = function (string $name, bool $ok, string $details) use (&$rows): void {
            $rows[] = [$name, $ok ? 'OK' : 'NEEDS SETUP', $details];
        };

        try {
            DB::connection()->getPdo();
            $check('Database', true, 'Connection successful');
        } catch (\Throwable $e) {
            $check('Database', false, $e->getMessage());
        }

        foreach (['users', 'orders', 'order_items', 'products', 'product_variants', 'pos_sales', 'backup_runs', 'social_accounts'] as $table) {
            $check("Table: {$table}", Schema::hasTable($table), Schema::hasTable($table) ? 'Available' : 'Missing');
        }

        $publicPath = public_path('storage');
        $storageOk = is_link($publicPath) && realpath($publicPath) === realpath(storage_path('app/public'));
        $check('Storage link', $storageOk, $storageOk ? 'Correct' : 'Run php artisan storage:link');

        $missingImages = 0;
        if (Schema::hasTable('product_images')) {
            Product::query()->with('images')->chunkById(100, function ($products) use (&$missingImages) {
                foreach ($products as $product) {
                    foreach ($product->images as $image) {
                        $path = ltrim((string) $image->image, '/');
                        if ($path !== '' && ! str_starts_with($path, 'http') && ! Storage::disk('public')->exists($path)) {
                            $missingImages++;
                        }
                    }
                }
            });
        }
        $check('Product images', $missingImages === 0, $missingImages . ' missing file(s)');

        $rates = Schema::hasTable('shipping_rates') ? ShippingRate::query()->where('is_active', true)->count() : 0;
        $check('Shipping rates', $rates > 0, $rates . ' active rate(s)');

        $mailReady = config('mail.default') !== 'log'
            && filled(config('mail.from.address'))
            && config('mail.from.address') !== 'hello@example.com';
        $check('Email', $mailReady, $mailReady ? 'Configured' : 'Configure SMTP in .env');

        foreach (['google', 'facebook'] as $provider) {
            $enabled = filter_var(config("social.{$provider}.enabled", false), FILTER_VALIDATE_BOOL);
            $configured = $enabled && filled(config("social.{$provider}.client_id")) && filled(config("social.{$provider}.client_secret"));
            $check(ucfirst($provider) . ' login', $configured, $configured ? 'Enabled' : 'Deferred / disabled');
        }

        foreach (['home', 'products.index', 'cart.index', 'checkout.index', 'admin.pos.index', 'admin.orders.index', 'privacy', 'terms'] as $route) {
            $check("Route: {$route}", Route::has($route), Route::has($route) ? 'Available' : 'Missing');
        }

        $this->table(['Check', 'Status', 'Details'], $rows);
        $this->newLine();
        $this->info('Audit completed. NEEDS SETUP items require configuration; no store data was changed.');
        return self::SUCCESS;
    }
}
