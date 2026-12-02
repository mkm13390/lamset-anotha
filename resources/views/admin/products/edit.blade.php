<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>تعديل المنتج</title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:Arial,"Segoe UI",sans-serif;background:#f6f6f7;color:#171717}.wrap{width:min(1180px,94%);margin:24px auto 70px}a{text-decoration:none;color:inherit}.top{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}.top h1{margin:5px 0}.muted{color:#777}.card{background:#fff;border:1px solid #e2e2e2;border-radius:15px;padding:18px;margin:14px 0}.grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}.field{display:flex;flex-direction:column;gap:6px}.field.full{grid-column:1/-1}label{font-weight:700;font-size:13px}input,select,textarea{width:100%;padding:11px;border:1px solid #d9d9d9;border-radius:9px;background:#fff;font:inherit}textarea{min-height:95px;resize:vertical}.checks{display:flex;gap:18px;flex-wrap:wrap}.checks label{display:flex;align-items:center;gap:7px;font-weight:600}.checks input{width:auto}.btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:10px;padding:11px 15px;background:#e21b23;color:#fff;font-weight:700;cursor:pointer}.btn.dark{background:#171717}.notice{padding:12px;border-radius:10px;margin:12px 0}.error{background:#fff0f0;color:#9f1c1c}.variant{border:1px solid #e7e7e7;border-radius:13px;padding:14px;margin:10px 0;background:#fafafa}.variant-head{display:flex;justify-content:space-between;gap:8px;align-items:center;margin-bottom:10px}.stock-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:9px;margin-top:10px}.image-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}.img-card{border:1px solid #ddd;border-radius:10px;padding:8px}.img-card img{width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:8px}.save{position:sticky;bottom:12px;display:flex;justify-content:flex-start;margin-top:16px}.save .btn{box-shadow:0 8px 30px rgba(0,0,0,.18);font-size:16px;padding:14px 22px}@media(max-width:760px){.grid,.stock-grid{grid-template-columns:1fr}.image-grid{grid-template-columns:repeat(2,1fr)}}
</style>
</head>
<body><div class="wrap">
<div class="top"><div><a class="muted" href="{{ route('admin.products.manage') }}">← إدارة المنتجات</a><h1>تعديل: {{ $product->name_ar }}</h1><div class="muted">يمكن تعديل بيانات المنتج والخيارات والمخزون والصور.</div></div><a class="btn dark" target="_blank" href="{{ route('products.show',$product) }}">عرض في المتجر</a></div>
@if($errors->any())<div class="notice error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form method="POST" action="{{ route('admin.products.update',$product) }}" enctype="multipart/form-data">@csrf @method('PATCH')
<section class="card"><h2>بيانات المنتج</h2><div class="grid">
<div class="field"><label>الاسم العربي</label><input name="name_ar" value="{{ old('name_ar',$product->name_ar) }}" required></div>
<div class="field"><label>الاسم الإنجليزي</label><input name="name_en" value="{{ old('name_en',$product->name_en) }}"></div>
<div class="field"><label>SKU المنتج</label><input name="sku" value="{{ old('sku',$product->sku) }}"></div>
<div class="field"><label>القسم</label><select name="category_id"><option value="">بدون قسم</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((int)old('category_id',$product->category_id)===(int)$category->id)>{{ $category->name_ar }}</option>@endforeach</select></div>
<div class="field"><label>السعر الأساسي</label><input type="number" step="0.001" min="0" name="price" value="{{ old('price',$product->price) }}"></div>
<div class="field"><label>السعر قبل الخصم</label><input type="number" step="0.001" min="0" name="compare_price" value="{{ old('compare_price',$product->compare_price) }}"></div>
<div class="field"><label>سعر التكلفة</label><input type="number" step="0.001" min="0" name="cost_price" value="{{ old('cost_price',$product->cost_price) }}"></div>
<div class="field"><label>الترتيب</label><input type="number" min="0" name="sort_order" value="{{ old('sort_order',$product->sort_order ?? 0) }}"></div>
<div class="field"><label>الوزن (كجم)</label><input type="number" step="0.001" min="0" name="weight" value="{{ old('weight',$product->weight) }}" placeholder="مثال: 0.450"></div>
<div class="field full"><label>الوصف العربي</label><textarea name="description_ar">{{ old('description_ar',$product->description_ar) }}</textarea></div>
<div class="field full"><label>الوصف الإنجليزي</label><textarea name="description_en">{{ old('description_en',$product->description_en) }}</textarea></div>
<div class="field full checks"><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$product->is_active))> فعال</label><label><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$product->is_featured ?? false))> مميز</label><label><input type="checkbox" name="is_new" value="1" @checked(old('is_new',$product->is_new ?? false))> وصل حديثًا</label></div>
</div></section>
<section class="card"><h2>الألوان والمقاسات والخيارات</h2><div class="muted">كل خيار يحتفظ بمخزونه المستقل في كل مخزن.</div>
@foreach($product->variants as $variant)
<div class="variant"><div class="variant-head"><strong>{{ $variant->sku }}</strong><label><input type="checkbox" name="variants[{{ $variant->id }}][is_active]" value="1" @checked($variant->is_active)> فعال</label></div><div class="grid">
<div class="field"><label>SKU</label><input name="variants[{{ $variant->id }}][sku]" value="{{ $variant->sku }}"></div>
<div class="field"><label>السعر الخاص بالخيار</label><input type="number" step="0.001" min="0" name="variants[{{ $variant->id }}][price]" value="{{ $variant->price }}"></div>
<div class="field"><label>اللون عربي</label><input name="variants[{{ $variant->id }}][color_name_ar]" value="{{ $variant->color_name_ar }}"></div>
<div class="field"><label>اللون English</label><input name="variants[{{ $variant->id }}][color_name_en]" value="{{ $variant->color_name_en }}"></div>
<div class="field"><label>رمز اللون HEX</label><input name="variants[{{ $variant->id }}][color_code]" value="{{ $variant->color_code }}" placeholder="#000000"></div>
<div class="field"><label>المقاس</label><input name="variants[{{ $variant->id }}][size]" value="{{ $variant->size }}"></div>
<div class="field full"><label>استبدال صورة هذا الخيار اختياري</label><input type="file" name="variant_images[{{ $variant->id }}]" accept="image/*"></div>
</div><div class="stock-grid">
@foreach($warehouses as $warehouse)
@php $stock=($stocksByVariant[$variant->id] ?? collect())->firstWhere('warehouse_id',$warehouse->id); @endphp
<div class="field"><label>{{ $warehouse->name }} · الإجمالي</label><input type="number" min="0" name="stocks[{{ $variant->id }}][{{ $warehouse->id }}]" value="{{ $stock?->quantity ?? 0 }}"><small class="muted">محجوز {{ $stock?->reserved_quantity ?? 0 }} · تالف {{ $stock?->damaged_quantity ?? 0 }} · عينات {{ $stock?->sample_quantity ?? 0 }}</small></div>
@endforeach
</div></div>
@endforeach
</section>
<section class="card"><h2>صور المنتج</h2>@if($product->images->isNotEmpty())<div class="image-grid">@foreach($product->images as $image)@php $u=str_starts_with($image->image,'http')?$image->image:asset('storage/'.$image->image); @endphp<div class="img-card"><img src="{{ $u }}" alt=""><label><input type="radio" name="primary_image_id" value="{{ $image->id }}"> الرئيسية</label><br><label><input type="checkbox" name="delete_images[]" value="{{ $image->id }}"> حذف</label></div>@endforeach</div>@endif<div class="field" style="margin-top:12px"><label>إضافة صور جديدة</label><input type="file" name="gallery[]" accept="image/*" multiple></div></section>
<div class="save"><button class="btn" type="submit">حفظ جميع التعديلات</button></div>
</form></div>
<!-- LAMSET EDIT LIVE BULK -->

<style>
#lamsetEditBulkBtn{
    position:fixed;
    left:18px;
    bottom:22px;
    width:64px;
    height:64px;
    border:0;
    border-radius:50%;
    background:#ed1c24;
    color:white;
    font-size:25px;
    z-index:9998;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
    cursor:pointer;
}

#lamsetEditBulkOverlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.58);
    z-index:9999;
    overflow:auto;
    padding:18px;
}

#lamsetEditBulkPanel{
    max-width:570px;
    margin:35px auto;
    background:white;
    color:#151515;
    border-radius:20px;
    padding:18px;
    direction:rtl;
}

.leb-head{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    margin-bottom:15px;
}

.leb-head h3{
    margin:0;
}

.leb-close{
    width:38px;
    height:38px;
    border:0;
    border-radius:10px;
    background:#eee;
    font-size:22px;
}

.leb-card{
    padding:14px;
    border:1px solid #e4e4e4;
    border-radius:14px;
    margin-bottom:12px;
}

.leb-card h4{
    margin:0 0 10px;
}

.leb-row{
    display:grid;
    grid-template-columns:1fr auto;
    gap:8px;
    margin-top:8px;
}

.leb-row.three{
    grid-template-columns:1fr 1fr auto;
}

.leb-row input,
.leb-row select{
    width:100%;
    min-width:0;
    padding:11px;
    border:1px solid #ddd;
    border-radius:9px;
    background:white;
}

.leb-action{
    border:0;
    border-radius:9px;
    padding:10px 14px;
    background:#171717;
    color:white;
    font-weight:700;
    cursor:pointer;
}

.leb-red{
    background:#ed1c24;
}

#lebStatus{
    padding:11px;
    border-radius:10px;
    background:#f5f5f5;
    line-height:1.8;
    font-size:13px;
}

@media(max-width:600px){
    #lamsetEditBulkPanel{
        margin:10px auto;
    }

    .leb-row.three{
        grid-template-columns:1fr;
    }
}
</style>


<button
    type="button"
    id="lamsetEditBulkBtn"
    title="أوامر جماعية"
>⚡</button>


<div id="lamsetEditBulkOverlay">

<div id="lamsetEditBulkPanel">

    <div class="leb-head">

        <div>
            <h3>⚡ أوامر جماعية</h3>
            <small>
                التغييرات تظهر فورًا قبل حفظ المنتج
            </small>
        </div>

        <button
            type="button"
            class="leb-close"
            id="lebClose"
        >×</button>

    </div>


    <div class="leb-card">

        <h4>💰 أسعار جميع الخيارات</h4>

        <div class="leb-row">

            <input
                id="lebPrice"
                type="number"
                min="0"
                step="0.001"
                placeholder="مثال 3.500"
            >

            <button
                type="button"
                class="leb-action leb-red"
                id="lebSetPrice"
            >
                تعيين للجميع
            </button>

        </div>


        <div class="leb-row three">

            <select id="lebPriceOperation">
                <option value="add">
                    زيادة مبلغ
                </option>

                <option value="subtract">
                    خفض مبلغ
                </option>

                <option value="percent_up">
                    زيادة %
                </option>

                <option value="percent_down">
                    خفض %
                </option>
            </select>

            <input
                id="lebPriceOperationValue"
                type="number"
                min="0"
                step="0.001"
                placeholder="القيمة"
            >

            <button
                type="button"
                class="leb-action"
                id="lebApplyPriceOperation"
            >
                تطبيق
            </button>

        </div>

    </div>


    <div class="leb-card">

        <h4>📦 المخزون</h4>

        <div class="leb-row">

            <select id="lebWarehouse">

                <option value="all">
                    جميع المخازن
                </option>

                @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->id }}">
                        {{ $warehouse->name }}
                        {{ $warehouse->is_default ? '★' : '' }}
                    </option>
                @endforeach

            </select>

            <span></span>

        </div>


        <div class="leb-row">

            <input
                id="lebStock"
                type="number"
                min="0"
                step="1"
                placeholder="مثال 10"
            >

            <button
                type="button"
                class="leb-action leb-red"
                id="lebSetStock"
            >
                تعيين للجميع
            </button>

        </div>


        <div class="leb-row three">

            <select id="lebStockOperation">
                <option value="add">
                    إضافة كمية
                </option>

                <option value="subtract">
                    خصم كمية
                </option>
            </select>

            <input
                id="lebStockOperationValue"
                type="number"
                min="0"
                step="1"
                placeholder="الكمية"
            >

            <button
                type="button"
                class="leb-action"
                id="lebApplyStockOperation"
            >
                تطبيق
            </button>

        </div>

    </div>


    <div id="lebStatus">
        جاهز للتطبيق.
    </div>

</div>
</div>


<script>
(() => {

    const overlay =
        document.getElementById(
            'lamsetEditBulkOverlay'
        );

    const status =
        document.getElementById(
            'lebStatus'
        );


    document.getElementById(
        'lamsetEditBulkBtn'
    )?.addEventListener(
        'click',
        () => {
            overlay.style.display='block';
        }
    );


    document.getElementById(
        'lebClose'
    )?.addEventListener(
        'click',
        () => {
            overlay.style.display='none';
        }
    );


    overlay?.addEventListener(
        'click',
        e => {
            if(e.target === overlay){
                overlay.style.display='none';
            }
        }
    );


    function fire(input){

        input.dispatchEvent(
            new Event(
                'input',
                {bubbles:true}
            )
        );

        input.dispatchEvent(
            new Event(
                'change',
                {bubbles:true}
            )
        );
    }


    function roundPrice(value){

        return (
            Math.round(
                Number(value) * 1000
            ) / 1000
        ).toFixed(3);
    }


    function priceInputs(){

        return Array.from(
            document.querySelectorAll(
                'input[name^="variants["][name$="[price]"]'
            )
        );
    }


    function stockInputs(){

        const warehouse =
            document.getElementById(
                'lebWarehouse'
            ).value;

        return Array.from(
            document.querySelectorAll(
                'input[name^="stocks["]'
            )
        ).filter(input => {

            if(warehouse === 'all'){
                return true;
            }

            const match =
                input.name.match(
                    /^stocks\[\d+\]\[(\d+)\]$/
                );

            return (
                match &&
                match[1] === warehouse
            );
        });
    }


    function success(
        text,
        count
    ){

        status.innerHTML =
            '<strong style="color:#15803d">' +
            '✓ ' + text +
            '</strong><br>' +
            'تم تعديل ' +
            count +
            ' خانة فورًا.';

    }


    document.getElementById(
        'lebSetPrice'
    )?.addEventListener(
        'click',
        () => {

            const value =
                Number(
                    document.getElementById(
                        'lebPrice'
                    ).value
                );

            if(
                !Number.isFinite(value) ||
                value < 0
            ){
                alert(
                    'أدخل سعرًا صحيحًا.'
                );
                return;
            }

            const inputs =
                priceInputs();

            inputs.forEach(input => {

                input.value =
                    roundPrice(value);

                fire(input);

            });

            success(
                'تم تعيين السعر للجميع',
                inputs.length
            );
        }
    );


    document.getElementById(
        'lebApplyPriceOperation'
    )?.addEventListener(
        'click',
        () => {

            const operation =
                document.getElementById(
                    'lebPriceOperation'
                ).value;

            const value =
                Number(
                    document.getElementById(
                        'lebPriceOperationValue'
                    ).value
                );

            if(
                !Number.isFinite(value) ||
                value < 0
            ){
                alert(
                    'أدخل قيمة صحيحة.'
                );
                return;
            }

            const inputs =
                priceInputs();

            inputs.forEach(input => {

                let current =
                    Number(
                        input.value || 0
                    );

                if(operation === 'add'){
                    current += value;
                }

                if(operation === 'subtract'){
                    current -= value;
                }

                if(
                    operation ===
                    'percent_up'
                ){
                    current +=
                        current *
                        (value / 100);
                }

                if(
                    operation ===
                    'percent_down'
                ){
                    current -=
                        current *
                        (value / 100);
                }

                current =
                    Math.max(
                        0,
                        current
                    );

                input.value =
                    roundPrice(current);

                fire(input);

            });

            success(
                'تم تعديل الأسعار',
                inputs.length
            );

        }
    );


    document.getElementById(
        'lebSetStock'
    )?.addEventListener(
        'click',
        () => {

            const value =
                Number(
                    document.getElementById(
                        'lebStock'
                    ).value
                );

            if(
                !Number.isFinite(value) ||
                value < 0
            ){
                alert(
                    'أدخل كمية صحيحة.'
                );
                return;
            }

            const inputs =
                stockInputs();

            inputs.forEach(input => {

                input.value =
                    Math.round(value);

                fire(input);

            });

            success(
                'تم تعيين المخزون',
                inputs.length
            );

        }
    );


    document.getElementById(
        'lebApplyStockOperation'
    )?.addEventListener(
        'click',
        () => {

            const operation =
                document.getElementById(
                    'lebStockOperation'
                ).value;

            const value =
                Number(
                    document.getElementById(
                        'lebStockOperationValue'
                    ).value
                );

            if(
                !Number.isFinite(value) ||
                value < 0
            ){
                alert(
                    'أدخل كمية صحيحة.'
                );
                return;
            }

            const inputs =
                stockInputs();

            inputs.forEach(input => {

                let current =
                    Number(
                        input.value || 0
                    );

                if(operation === 'add'){
                    current += value;
                }

                if(
                    operation ===
                    'subtract'
                ){
                    current -= value;
                }

                current =
                    Math.max(
                        0,
                        Math.round(current)
                    );

                input.value =
                    current;

                fire(input);

            });

            success(
                'تم تعديل المخزون',
                inputs.length
            );

        }
    );

})();
</script>

</body></html>
