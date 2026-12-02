<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width,initial-scale=1">

<title>التخفيضات المجدولة</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:Arial,"Segoe UI",sans-serif;
    background:#f5f5f7;
    color:#171717
}
a{text-decoration:none;color:inherit}
button,input,select{font:inherit}
.wrap{
    width:min(1150px,94%);
    margin:24px auto 70px
}
.top{
    display:flex;
    justify-content:space-between;
    gap:12px;
    align-items:center;
    flex-wrap:wrap;
    margin-bottom:18px
}
h1{margin:5px 0}
.back{color:#e21b23}
.search{
    display:flex;
    gap:8px;
    margin-bottom:15px
}
.search input{
    flex:1;
    min-width:0;
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px
}
.btn{
    border:0;
    background:#e21b23;
    color:#fff;
    padding:11px 15px;
    border-radius:10px;
    font-weight:700
}
.notice{
    padding:12px;
    border-radius:10px;
    margin-bottom:12px
}
.ok{background:#e9f8ef;color:#126b3d}
.err{background:#fff0f0;color:#a31d1d}
.card{
    background:#fff;
    border:1px solid #e3e3e3;
    border-radius:16px;
    padding:16px;
    margin-bottom:14px
}
.product-title{
    font-size:19px;
    font-weight:800;
    margin-bottom:12px
}
.table{
    overflow:auto;
    margin-bottom:13px
}
table{
    width:100%;
    border-collapse:collapse;
    min-width:650px
}
th,td{
    padding:9px;
    border-bottom:1px solid #eee;
    text-align:right;
    font-size:12px
}
th{background:#f7f7f8}
.sale{color:#e21b23;font-weight:800}
.form-grid{
    display:grid;
    grid-template-columns:
        1fr 1fr 1fr 1fr auto;
    gap:8px;
    align-items:end
}
.field label{
    display:block;
    font-size:11px;
    color:#777;
    margin-bottom:5px
}
.field input,
.field select{
    width:100%;
    padding:10px;
    border:1px solid #ddd;
    border-radius:9px
}
.actions{
    display:flex;
    gap:8px;
    margin-top:10px
}
.clear{
    background:#171717
}
.pager{margin-top:15px}
@media(max-width:750px){
    .form-grid{
        grid-template-columns:1fr 1fr
    }
    .form-grid .btn{
        grid-column:1/-1
    }
}
</style>
</head>

<body>
<div class="wrap">

    <div class="top">
        <div>
            <a class="back"
               href="{{ route('admin.products.manage') }}">
                ← إدارة المنتجات
            </a>
            <h1>🏷 التخفيضات المجدولة</h1>
            <small>
                السعر يتفعّل وينتهي تلقائيًا حسب التاريخ والوقت.
            </small>
        </div>
    </div>

    @if(session('success'))
        <div class="notice ok">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="notice err">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="card" style="border:2px solid #e21b23">
        <h2 style="margin-bottom:10px">تخفيض على المتجر بالكامل</h2>
        <p style="font-size:13px;color:#666;margin-bottom:12px">يطبق على جميع الموديلات النشطة، مع إمكانية استثناء منتجات أو موديلات محددة.</p>
        <form method="POST" action="{{ route('admin.products.discounts.store') }}">
            @csrf
            <input type="hidden" name="scope" value="store">
            <div class="form-grid">
                <div class="field"><label>نوع التخفيض</label><select name="mode" required><option value="percent">نسبة مئوية %</option><option value="fixed">مبلغ خصم ثابت من السعر</option></select></div>
                <div class="field"><label>القيمة</label><input type="number" name="value" min="0.001" step="0.001" required></div>
                <div class="field"><label>يبدأ في</label><input type="datetime-local" name="starts_at"></div>
                <div class="field"><label>ينتهي في</label><input type="datetime-local" name="ends_at"></div>
                <button class="btn" type="submit">تطبيق على المتجر</button>
            </div>
            <div class="form-grid" style="margin-top:12px">
                <div class="field"><label>استثناء منتجات</label><select name="excluded_product_ids[]" multiple size="5">@foreach($allProducts as $item)<option value="{{ $item->id }}">{{ $item->name_ar }}</option>@endforeach</select></div>
                <div class="field"><label>استثناء موديلات / خيارات</label><select name="excluded_variant_ids[]" multiple size="5">@foreach($allVariants as $item)<option value="{{ $item->id }}">{{ $item->product?->name_ar }} — {{ $item->color_name_ar }} {{ $item->size }} ({{ $item->sku }})</option>@endforeach</select></div>
            </div>
        </form>
    </section>

    <form class="search" method="GET">
        <input
            name="q"
            value="{{ $search }}"
            placeholder="بحث عن منتج أو SKU أو لون أو مقاس"
        >
        <button class="btn">بحث</button>
    </form>

    @forelse($products as $product)

        <section class="card">

            <div class="product-title">
                {{ $product->name_ar }}
                @if($product->name_en)
                    <small>
                        · {{ $product->name_en }}
                    </small>
                @endif
            </div>

            <form
                method="POST"
                action="{{ route('admin.products.discounts.store') }}"
            >
                @csrf

                <input
                    type="hidden"
                    name="product_id"
                    value="{{ $product->id }}"
                >

                <div class="table">
                    <table>
                        <thead>
                        <tr>
                            <th>✓</th>
                            <th>الخيار</th>
                            <th>SKU</th>
                            <th>السعر الأساسي</th>
                            <th>سعر التخفيض</th>
                            <th>الفترة</th>
                        </tr>
                        </thead>

                        <tbody>
                        @foreach($product->variants as $variant)
                            <tr>
                                <td>
                                    <input
                                        type="checkbox"
                                        name="variant_ids[]"
                                        value="{{ $variant->id }}"
                                    >
                                </td>

                                <td>
                                    {{ $variant->color_name_ar ?: '—' }}
                                    {{ $variant->size ? ' / '.$variant->size : '' }}
                                </td>

                                <td>
                                    {{ $variant->sku ?: '—' }}
                                </td>

                                <td>
                                    {{ number_format(
                                        (float)(
                                            $variant->price
                                            ?? $product->price
                                            ?? 0
                                        ),
                                        3
                                    ) }}
                                </td>

                                <td class="sale">
                                    {{ $variant->sale_price !== null
                                        ? number_format(
                                            (float)$variant->sale_price,
                                            3
                                        )
                                        : '—'
                                    }}
                                </td>

                                <td>
                                    {{ $variant->sale_starts_at ?: 'الآن' }}
                                    <br>
                                    إلى:
                                    {{ $variant->sale_ends_at ?: 'بدون نهاية' }}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <small>
                    إذا لم تحدد أي خيار، سيطبق الأمر على جميع خيارات المنتج.
                </small>

                <div class="form-grid">

                    <div class="field">
                        <label>نوع التخفيض</label>
                        <select name="mode">
                            <option value="fixed">
                                سعر تخفيض ثابت
                            </option>
                            <option value="percent">
                                نسبة خصم %
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label>السعر / النسبة</label>
                        <input
                            type="number"
                            name="value"
                            min="0.001"
                            step="0.001"
                            placeholder="مثال 2.500 أو 20"
                        >
                    </div>

                    <div class="field">
                        <label>يبدأ</label>
                        <input
                            type="datetime-local"
                            name="starts_at"
                        >
                    </div>

                    <div class="field">
                        <label>ينتهي</label>
                        <input
                            type="datetime-local"
                            name="ends_at"
                        >
                    </div>

                    <button class="btn" type="submit">
                        تطبيق التخفيض
                    </button>

                </div>
            </form>

            <form
                method="POST"
                action="{{ route('admin.products.discounts.store') }}"
                style="margin-top:9px"
            >
                @csrf
                <input
                    type="hidden"
                    name="product_id"
                    value="{{ $product->id }}"
                >
                <input
                    type="hidden"
                    name="mode"
                    value="clear"
                >

                <button
                    class="btn clear"
                    type="submit"
                    onclick="return confirm('إلغاء التخفيض عن جميع خيارات هذا المنتج؟')"
                >
                    إلغاء التخفيض المجدول
                </button>
            </form>

        </section>

    @empty

        <section class="card">
            لا توجد منتجات.
        </section>

    @endforelse

    <div class="pager">
    </div>

</div>
</body>
</html>
