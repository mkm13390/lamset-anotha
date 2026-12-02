<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الجرد</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#f5f6f8;color:#171717;font-family:Tahoma,Arial,sans-serif}
        .wrap{max-width:1180px;margin:auto;padding:22px}
        .top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px}
        h1{font-size:26px;margin:0}
        .back{color:#e71928;text-decoration:none;font-weight:700}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:20px;margin-bottom:18px}
        .meta{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
        .meta div{background:#f8f9fb;border-radius:12px;padding:13px}
        .meta small{display:block;color:#777;margin-bottom:5px}
        .badge{display:inline-block;padding:5px 10px;border-radius:999px;background:#eef2ff}
        .success{background:#ecfdf3;color:#166534;border:1px solid #bbf7d0;padding:12px;border-radius:12px;margin-bottom:14px}
        .error{background:#fff1f2;color:#9f1239;border:1px solid #fecdd3;padding:12px;border-radius:12px;margin-bottom:14px}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:760px}
        th,td{padding:12px 10px;border-bottom:1px solid #eee;text-align:right;vertical-align:middle}
        th{background:#f8f9fb;font-size:14px}
        input[type=number]{width:120px;padding:10px;border:1px solid #d1d5db;border-radius:9px;font-size:16px}
        .btn{border:0;background:#ed1c24;color:#fff;padding:13px 20px;border-radius:12px;font-weight:700;font-size:16px;cursor:pointer}
        .muted{color:#777;font-size:13px}
        .diff{font-weight:700}
        @media(max-width:720px){.wrap{padding:14px}.meta{grid-template-columns:1fr 1fr}h1{font-size:22px}}
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <h1>جلسة الجرد</h1>
        <a class="back" href="{{ route('admin.inventory.counts.index') }}">← العودة إلى سجل الجرد</a>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            <strong>يرجى مراجعة البيانات:</strong>
            <ul>
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <section class="card">
        <div class="meta">
            <div><small>رقم الجرد</small><strong>{{ $stockCount->count_number }}</strong></div>
            <div><small>المخزن</small><strong>{{ optional($stockCount->warehouse)->name ?? '—' }}</strong></div>
            <div><small>النوع</small><strong>{{ $stockCount->type === 'full' ? 'شامل' : 'جزئي' }}</strong></div>
            <div><small>الحالة</small><span class="badge">{{ $stockCount->status === 'completed' ? 'مكتمل' : 'قيد الجرد' }}</span></div>
        </div>
    </section>

    <section class="card">
        <h2 style="margin-top:0">الأصناف</h2>
        <p class="muted">اكتب الكمية الفعلية الموجودة أمامك. عند اعتماد الجرد سيتم تسوية مخزون هذا المخزن حسب الكمية الفعلية.</p>

        <form method="POST" action="{{ route('admin.inventory.counts.complete', $stockCount) }}">
            @csrf
            @method('PATCH')

            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>SKU</th>
                        <th>اللون / المقاس</th>
                        <th>كمية النظام</th>
                        <th>الكمية الفعلية</th>
                        <th>الفرق</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($stockCount->items as $item)
                        @php
                            $variant = $item->variant;
                            $product = optional($variant)->product;
                            $oldCounted = old('counted_quantities.'.$item->id);
                            $shownCounted = $oldCounted !== null ? $oldCounted : ($item->counted_quantity ?? $item->system_quantity);
                        @endphp
                        <tr>
                            <td>{{ optional($product)->name_ar ?? optional($product)->name_en ?? 'منتج' }}</td>
                            <td>{{ optional($variant)->sku ?? '—' }}</td>
                            <td>
                                {{ optional($variant)->color_name_ar ?? optional($variant)->color_name_en ?? '—' }}
                                @if(optional($variant)->size)
                                    / {{ $variant->size }}
                                @endif
                            </td>
                            <td>{{ (int) $item->system_quantity }}</td>
                            <td>
                                @if($stockCount->status === 'completed')
                                    <strong>{{ (int) $item->counted_quantity }}</strong>
                                @else
                                    <input
                                        type="number"
                                        min="0"
                                        step="1"
                                        required
                                        name="counted_quantities[{{ $item->id }}]"
                                        value="{{ $shownCounted }}"
                                        data-system="{{ (int) $item->system_quantity }}"
                                        oninput="updateDiff(this)"
                                    >
                                @endif
                            </td>
                            <td class="diff" id="diff-{{ $item->id }}">
                                @if($stockCount->status === 'completed')
                                    {{ (int) $item->difference }}
                                @else
                                    {{ (int)$shownCounted - (int)$item->system_quantity }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;padding:28px;color:#777">لا توجد أصناف في جلسة الجرد.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if($stockCount->status !== 'completed' && $stockCount->items->isNotEmpty())
                <div style="margin-top:18px">
                    <button class="btn" type="submit" onclick="return confirm('هل أنت متأكد من اعتماد الجرد؟ سيتم تحديث كميات المخزون حسب الكميات الفعلية المدخلة.')">
                        اعتماد الجرد وتحديث المخزون
                    </button>
                </div>
            @endif
        </form>
    </section>
</div>

<script>
function updateDiff(input){
    const system = parseInt(input.dataset.system || '0', 10);
    const counted = parseInt(input.value || '0', 10);
    const id = input.name.match(/\[(\d+)\]/);
    if(id){
        const cell = document.getElementById('diff-' + id[1]);
        if(cell) cell.textContent = counted - system;
    }
}
</script>
</body>
</html>
