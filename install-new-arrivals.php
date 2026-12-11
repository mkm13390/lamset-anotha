<?php
// تشغيل من مجلد المشروع:  php install-auto-badges.php
// وصل حديثًا: صفحة منتجات جديدة + مدة قابلة للتعديل من إعدادات المتجر + شارتا "جديد" و"سولد أوت" تلقائيًا.
// يأخذ نسخة احتياطية .bak-before-auto-badges لكل ملف، ولا يغيّر شيئًا إن لم يجد المكان المتوقع.

$newDays = "(int) (config('storefront.storefront.new_days') ?: 30)";
$base = getcwd();

$jobs = [
    'resources/views/products/index.blade.php' => [
        'done' => 'badge-soldout',
        'steps' => [[
            'find' => '@if($product->is_new && ! $hasCustomNewBadge)<span class="badge-new">جديد</span>@endif',
            'put'  => <<<'BLADE'
@once<style>.badge-soldout{background:#2b2b2b!important;color:#fff!important}.product-image:has(.badge-soldout) img{filter:grayscale(.55);opacity:.72}</style>@endonce
                    @php $autoNew = $product->is_new || ($product->created_at && $product->created_at->gt(now()->subDays(__NEWDAYS__))); @endphp
                    @if($stock <= 0)<span class="badge-new badge-soldout">سولد أوت</span>@elseif($autoNew && ! $hasCustomNewBadge)<span class="badge-new">جديد</span>@endif
BLADE,
        ]],
    ],
    'resources/views/products/welcome.blade.php' => [
        'done' => '__autoNew',
        'steps' => [
            [
                'find' => '$stock = (int) ($variant?->stock_quantity ?? 0);',
                'put'  => '$stock = (int) $product->variants->where(\'is_active\', true)->sum(\'stock_quantity\');' . "\n"
                        . '                    $__autoNew = !empty($product->is_new) || ($product->created_at && $product->created_at->gt(now()->subDays(__NEWDAYS__)));',
            ],
            [
                'find' => "\$badge = \$stock <= 0 ? 'نفد' : (\$discount > 0 ? ('خصم ' . \$discount . '%') : ((\$product->is_best_seller ?? false) ? 'الأكثر طلبًا' : 'جديد'));",
                'put'  => "\$badge = \$stock <= 0 ? 'سولد أوت' : (\$discount > 0 ? ('خصم ' . \$discount . '%') : ((\$product->is_best_seller ?? false) ? 'الأكثر طلبًا' : (\$__autoNew ? 'جديد' : '')));",
            ],
            [
                'find' => "\$badgeEn = \$stock <= 0 ? 'Sold out' : (\$discount > 0 ? ('-' . \$discount . '%') : ((\$product->is_best_seller ?? false) ? 'Best seller' : 'New'));",
                'put'  => "\$badgeEn = \$stock <= 0 ? 'Sold out' : (\$discount > 0 ? ('-' . \$discount . '%') : ((\$product->is_best_seller ?? false) ? 'Best seller' : (\$__autoNew ? 'New' : '')));",
            ],
            [
                'find' => '<span class="la-product__badge {{ $stock <= 0 ? \'is-muted\' : \'\' }}"',
                'put'  => '@if($badge !== \'\')<span class="la-product__badge {{ $stock <= 0 ? \'is-muted\' : \'\' }}"',
            ],
            [
                'find' => '{{ $badge }}</span>',
                'put'  => '{{ $badge }}</span>@endif',
            ],
        ],
    ],
    'resources/views/products/show.blade.php' => [
        'done' => '__showNew',
        'steps' => [[
            'find' => <<<'BLADE'
                @if(!empty($product->is_new))<span class="ps-badge-new">جديد</span>@endif
BLADE,
            'put'  => <<<'BLADE'
                @php
                    $__showStock = (int) $product->variants->where('is_active', true)->sum('stock_quantity');
                    $__showNew = !empty($product->is_new) || ($product->created_at && $product->created_at->gt(now()->subDays(__NEWDAYS__)));
                @endphp
                @if($__showStock <= 0)
                    <span class="ps-badge-new" style="background:#6b6b6b">سولد أوت</span>
                @elseif($__showNew)
                    <span class="ps-badge-new">جديد</span>
                @endif
BLADE,
        ]],
    ],
];

$jobs['routes/web.php'] = [
    'done' => "request->boolean('new')",
    'steps' => [[
        'find' => "    // on_sale filter\n    if (\$request->boolean('on_sale')) {",
        'put'  => <<<'PHPX'
    if ($request->boolean('new')) {
        $newDays = (int) (config('storefront.storefront.new_days') ?: 30);
        $query->where(function ($builder) use ($newDays) {
            $builder
                ->where('created_at', '>=', now()->subDays($newDays))
                ->orWhere('is_new', true);
        });
    }

    // on_sale filter
    if ($request->boolean('on_sale')) {
PHPX,
    ]],
];
$jobs['app/Http/Controllers/Admin/StoreSettingsController.php'] = [
    'done' => 'new_days',
    'steps' => [
        ['find' => "'storefront.enable_gift_finder' => ['nullable', 'boolean'],",
         'put'  => "'storefront.enable_gift_finder' => ['nullable', 'boolean'],\n            'storefront.new_days' => ['nullable', 'integer', 'min:1', 'max:365'],"],
        ['find' => "'enable_recently_viewed', 'enable_shop_the_look', 'enable_gift_finder',",
         'put'  => "'enable_recently_viewed', 'enable_shop_the_look', 'enable_gift_finder', 'new_days',"],
        ['find' => '        $allowed = [',
         'put'  => "        \$validated['storefront']['new_days'] = (int) (\$validated['storefront']['new_days'] ?? 30) ?: 30;\n\n        \$allowed = ["],
    ],
];
$jobs['resources/views/admin/settings/index.blade.php'] = [
    'done' => 'storefront[new_days]',
    'steps' => [[
        'find' => '<div class="card"><h2>ميزات واجهة المتجر</h2>',
        'put'  => '<div class="card"><h2>وصل حديثًا</h2><div class="grid"><div class="field"><label>مدة بقاء المنتج الجديد في "وصل حديثًا" (بالأيام)</label><input type="number" min="1" max="365" name="storefront[new_days]" value="{{ old(\'storefront.new_days\', $settings[\'storefront\'][\'new_days\'] ?? 30) }}"></div></div></div>' . "\n" . '<div class="card"><h2>ميزات واجهة المتجر</h2>',
    ]],
];
$jobs['resources/views/layouts/store.blade.php'] = [
    'done' => "products.index', ['new' => 1]",
    'all'  => true,
    'steps' => [[
        'find' => "{{ url('/#new-arrivals') }}",
        'put'  => "{{ route('products.index', ['new' => 1]) }}",
    ]],
];
$jobs['resources/views/products/welcome.blade.php']['steps'][] = [
    'find' => "route('products.index', ['sort' => 'newest'])",
    'put'  => "route('products.index', ['new' => 1])",
];


foreach ($jobs as $rel => $job) {
    $path = $base . '/' . $rel;
    if (!is_file($path)) { echo "✗ غير موجود: $rel\n"; continue; }
    $src = file_get_contents($path);
    if (str_contains($src, $job['done'])) {
        if (str_contains($src, 'subDays(14)')) {
            copy($path, $path . '.bak-before-auto-badges');
            file_put_contents($path, str_replace('subDays(14)', 'subDays(' . $newDays . ')', $src));
            echo "✓ حُدّثت مدة جديد (من 14 يومًا إلى الإعداد): $rel\n";
        } else { echo "• سبق تعديله: $rel\n"; }
        continue;
    }
    $crlf = str_contains($src, "\r\n");
    $s = str_replace("\r\n", "\n", $src);
    $ok = true;
    foreach ($job['steps'] as $st) {
        $n = substr_count($s, $st['find']);
        if ($n < 1 || ($n !== 1 && empty($job['all']))) { echo "✗ لم أجد المكان المتوقع (وُجد $n مرة) في: $rel\n   → " . strtok($st['find'], "\n") . "\n"; $ok = false; break; }
        $s = str_replace($st['find'], str_replace('__NEWDAYS__', $newDays, $st['put']), $s);
    }
    if (!$ok) continue;
    copy($path, $path . '.bak-before-auto-badges');
    file_put_contents($path, $crlf ? str_replace("\n", "\r\n", $s) : $s);
    echo "✓ تم: $rel\n";
}
