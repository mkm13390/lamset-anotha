<?php
namespace App\Services;
use App\Models\Category;
use Illuminate\Support\Facades\File;

class StoreSections
{
    public function read(): array
    {
        $path = storage_path('app/store-sections.json');
        if (File::exists($path)) {
            return json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
        }
        return ['layout' => 'grid', 'cards' => Category::query()->where('is_active', true)->orderBy('sort_order')->get()->map(fn ($category) => [
            'id' => 'category-'.$category->id,
            'name' => $category->name_ar,
            'description' => $category->name_en ?? '',
            'url' => '/products?category='.$category->id,
            'size' => 'medium', 'image' => null,
        ])->all()];
    }

    public function save(array $settings): void
    {
        $path = storage_path('app/store-sections.json');
        File::ensureDirectoryExists(dirname($path));
        File::replace($path, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }
}
