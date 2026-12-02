<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>إدارة المنتجات</title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:Arial,"Segoe UI",sans-serif;background:#f6f6f7;color:#171717}a{text-decoration:none;color:inherit}.wrap{width:min(1180px,94%);margin:24px auto 70px}.top{display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:16px}.top h1{margin:0}.muted{color:#777}.btn{display:inline-flex;align-items:center;gap:7px;background:#e21b23;color:#fff;border:0;border-radius:10px;padding:11px 14px;font-weight:700}.btn.dark{background:#171717}.notice{padding:12px 14px;border-radius:10px;background:#e9f8ef;color:#176b3a;margin-bottom:14px}.search{display:flex;gap:8px;margin-bottom:16px}.search input{flex:1;min-width:0;padding:12px;border:1px solid #ddd;border-radius:10px;background:#fff}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.card{background:#fff;border:1px solid #e2e2e2;border-radius:16px;overflow:hidden}.image{height:180px;background:#eee;display:grid;place-items:center}.image img{width:100%;height:100%;object-fit:cover}.body{padding:14px}.body h3{margin:0   5px}.meta{font-size:12px;color:#777;line-height:1.8}.actions{display:flex;gap:8px;margin-top:12px}.actions .btn{padding:9px 12px}.pager{margin-top:16px}@media(max-width:850px){.grid{grid-template-columns:repeat(2,1fr)}}@media(max-width:560px){.grid{grid-template-columns:1fr}.image{height:220px}}
</style>

<style>
/* LAMSET PRODUCT VIEW OPTIONS */

.product-view-toolbar{
    background:#fff;
    border:1px solid #e2e2e2;
    border-radius:14px;
    padding:12px 14px;
    margin:14px 0;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    flex-wrap:wrap;
}

.product-view-title{
    font-weight:800;
    font-size:14px;
}

.product-view-buttons{
    display:flex;
    gap:7px;
    flex-wrap:wrap;
}

.product-view-btn{
    border:1px solid #ddd;
    background:#fff;
    color:#222;
    border-radius:10px;
    min-height:42px;
    padding:8px 12px;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    font-weight:700;
}

.product-view-btn span{
    font-size:18px;
}

.product-view-btn.active{
    background:#171717;
    color:#fff;
    border-color:#171717;
}


/* كبير */

#productGrid[data-product-view="large"]{
    display:grid !important;
    grid-template-columns:repeat(2,minmax(0,1fr)) !important;
    gap:18px !important;
}

#productGrid[data-product-view="large"] .image{
    height:360px !important;
}

#productGrid[data-product-view="large"] .image img{
    width:100%;
    height:100%;
    object-fit:cover;
}


/* شبكة */

#productGrid[data-product-view="grid"]{
    display:grid !important;
    grid-template-columns:repeat(4,minmax(0,1fr)) !important;
    gap:14px !important;
}

#productGrid[data-product-view="grid"] .image{
    height:230px !important;
}

#productGrid[data-product-view="grid"] .image img{
    width:100%;
    height:100%;
    object-fit:cover;
}


/* مضغوط */

#productGrid[data-product-view="compact"]{
    display:grid !important;
    grid-template-columns:repeat(6,minmax(0,1fr)) !important;
    gap:9px !important;
}

#productGrid[data-product-view="compact"] .card{
    border-radius:12px !important;
}

#productGrid[data-product-view="compact"] .image{
    height:145px !important;
}

#productGrid[data-product-view="compact"] .image img{
    width:100%;
    height:100%;
    object-fit:cover;
}

#productGrid[data-product-view="compact"] .body{
    padding:9px !important;
}

#productGrid[data-product-view="compact"] h3{
    font-size:14px !important;
    margin:0 0 4px !important;
}

#productGrid[data-product-view="compact"] .muted{
    font-size:10px !important;
}

#productGrid[data-product-view="compact"] .meta{
    font-size:10px !important;
    line-height:1.7 !important;
}

#productGrid[data-product-view="compact"] .actions{
    gap:4px !important;
}

#productGrid[data-product-view="compact"] .actions .btn{
    padding:7px 8px !important;
    font-size:11px !important;
}


/* قائمة */

#productGrid[data-product-view="list"]{
    display:grid !important;
    grid-template-columns:1fr !important;
    gap:8px !important;
}

#productGrid[data-product-view="list"] .card{
    display:grid !important;
    grid-template-columns:120px minmax(0,1fr) !important;
    align-items:stretch !important;
    min-height:120px !important;
}

#productGrid[data-product-view="list"] .image{
    height:120px !important;
    min-height:120px !important;
}

#productGrid[data-product-view="list"] .image img{
    width:100%;
    height:100%;
    object-fit:cover;
}

#productGrid[data-product-view="list"] .body{
    padding:12px !important;
    display:flex !important;
    flex-direction:column !important;
    justify-content:center !important;
}

#productGrid[data-product-view="list"] h3{
    margin:0 0 4px !important;
}

#productGrid[data-product-view="list"] .actions{
    margin-top:8px !important;
}


/* الجوال */

@media(max-width:900px){

    #productGrid[data-product-view="grid"]{
        grid-template-columns:repeat(3,minmax(0,1fr)) !important;
    }

    #productGrid[data-product-view="compact"]{
        grid-template-columns:repeat(4,minmax(0,1fr)) !important;
    }
}

@media(max-width:650px){

    .product-view-toolbar{
        align-items:stretch;
    }

    .product-view-buttons{
        display:grid;
        grid-template-columns:repeat(4,1fr);
        width:100%;
    }

    .product-view-btn{
        padding:8px 4px;
        font-size:11px;
        flex-direction:column;
        gap:2px;
    }

    #productGrid[data-product-view="large"]{
        grid-template-columns:1fr !important;
    }

    #productGrid[data-product-view="large"] .image{
        height:330px !important;
    }

    #productGrid[data-product-view="grid"]{
        grid-template-columns:repeat(2,minmax(0,1fr)) !important;
        gap:9px !important;
    }

    #productGrid[data-product-view="grid"] .image{
        height:190px !important;
    }

    #productGrid[data-product-view="compact"]{
        grid-template-columns:repeat(2,minmax(0,1fr)) !important;
        gap:7px !important;
    }

    #productGrid[data-product-view="compact"] .image{
        height:135px !important;
    }

    #productGrid[data-product-view="list"] .card{
        grid-template-columns:95px minmax(0,1fr) !important;
        min-height:105px !important;
    }

    #productGrid[data-product-view="list"] .image{
        height:105px !important;
        min-height:105px !important;
    }
}
</style>

</head>
<body><div class="wrap">
<div class="top"><div><a class="muted" href="{{ route('admin.dashboard') }}">← لوحة التحكم</a><h1>إدارة وتعديل المنتجات</h1><div class="muted">اختاري المنتج ثم اضغطي تعديل.</div></div><a class="btn dark" href="{{ route('admin.products.bulk.index') }}">⚡ أوامر جماعية</a><a class="btn" href="{{ route('admin.products.create') }}">+ إضافة منتج</a></div>
@if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
<form class="search" method="GET"><input name="search" value="{{ $search }}" placeholder="بحث بالاسم أو SKU أو اللون أو المقاس"><button class="btn dark" type="submit">بحث</button></form>

<div class="product-view-toolbar">
    <div class="product-view-title">طريقة العرض</div>

    <div class="product-view-buttons">
        <button type="button" class="product-view-btn" data-view="large">
            <span>▣</span> كبير
        </button>

        <button type="button" class="product-view-btn" data-view="grid">
            <span>▦</span> شبكة
        </button>

        <button type="button" class="product-view-btn" data-view="compact">
            <span>▥</span> مضغوط
        </button>

        <button type="button" class="product-view-btn" data-view="list">
            <span>☷</span> قائمة
        </button>
    </div>
</div>

<div class="grid" id="productGrid" data-product-view="grid">
@forelse($products as $product)
@php $image=$product->images->first()?->image; $imageUrl=$image ? (str_starts_with($image,'http') ? $image : asset('storage/'.$image)) : null; $stock=(int)$product->variants->sum('stock_quantity'); @endphp
<div class="card"><div class="image">@if($imageUrl)<img src="{{ $imageUrl }}" alt="">@else<span style="font-size:44px">👜</span>@endif</div><div class="body"><h3>{{ $product->name_ar }}</h3>@if($product->name_en)<div class="muted">{{ $product->name_en }}</div>@endif<div class="meta">SKU: {{ $product->sku ?: '—' }}<br>الخيارات: {{ $product->variants->count() }} · المتاح: {{ $stock }}<br>الحالة: {{ $product->is_active ? 'فعال' : 'متوقف' }}</div><div class="actions"><a class="btn" href="{{ route('admin.products.edit',$product) }}">✎ تعديل المنتج</a><a class="btn dark" target="_blank" href="{{ route('products.show',$product) }}">عرض</a>
<form method="POST" action="{{ route('admin.products.destroy',$product) }}" style="display:inline" onsubmit="return confirm('هل أنت متأكد من حذف المنتج؟');">
@csrf
@method('DELETE')
<button type="submit" class="btn delete">🗑 حذف</button>
</form></div></div></div>
@empty<div class="card"><div class="body">لا توجد منتجات مطابقة.</div></div>@endforelse
</div><div class="pager">{{ $products->links('vendor.pagination.custom') }}</div>
</div>
<script>
(() => {
    const grid = document.getElementById('productGrid');
    const buttons = document.querySelectorAll('.product-view-btn');

    if (!grid || !buttons.length) return;

    const allowed = ['large','grid','compact','list'];

    let selected =
        localStorage.getItem('lamsetProductAdminView') || 'grid';

    if (!allowed.includes(selected)) {
        selected = 'grid';
    }

    function apply(view) {
        grid.setAttribute('data-product-view', view);

        buttons.forEach(button => {
            button.classList.toggle(
                'active',
                button.dataset.view === view
            );
        });

        localStorage.setItem(
            'lamsetProductAdminView',
            view
        );
    }

    buttons.forEach(button => {
        button.addEventListener('click', () => {
            apply(button.dataset.view);
        });
    });

    apply(selected);
})();
</script>


<style>
/* FIX PRODUCT CARDS */
#productGrid{
display:grid !important;
grid-template-columns:repeat(3,minmax(0,1fr)) !important;
gap:16px !important;
}

#productGrid .card{
overflow:hidden !important;
background:#fff !important;
border-radius:16px !important;
border:1px solid #ddd !important;
}

#productGrid .image{
height:220px !important;
overflow:hidden !important;
display:flex !important;
align-items:center !important;
justify-content:center !important;
}

#productGrid .image img{
width:100% !important;
height:100% !important;
object-fit:contain !important;
display:block !important;
}

#productGrid h3{
font-size:16px !important;
margin:10px !important;
}

#productGrid .actions{
display:flex !important;
gap:8px !important;
padding:10px !important;
}

.product-view-btn{
font-size:14px !important;
}

@media(max-width:700px){
#productGrid{
grid-template-columns:repeat(2,minmax(0,1fr)) !important;
}
}
</style>


<style>
.pager nav svg{
    width:18px !important;
    height:18px !important;
}

.pager nav a,
.pager nav span{
    font-size:14px !important;
    padding:6px 10px !important;
}

.pager nav{
    display:flex;
    justify-content:center;
    gap:5px;
}
</style>

</body></html>
