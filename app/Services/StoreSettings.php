<?php
namespace App\Services;

use Illuminate\Support\Facades\File;

class StoreSettings
{
    public function merge(array $changes): void
    {
        $path = storage_path('app/store-settings.json');
        File::ensureDirectoryExists(dirname($path));
        $lock = fopen($path . '.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX)) {
            throw new \RuntimeException('تعذر قفل الإعدادات للحفظ.');
        }
        try {
            $current = File::exists($path)
                ? json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR) : [];
            $settings = array_replace_recursive($current, $changes);
            File::replace($path, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
            foreach ($changes as $section => $values) {
                foreach ($values as $key => $value) config()->set("storefront.$section.$key", $value);
            }
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}
