<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>إضافة منتج يدويًا | لمسة أنوثة</title>
<link rel="icon" href="{{ asset('images/logo.jpeg') }}">
<style>
*{box-sizing:border-box} :root{--red:#e21b23;--bg:#f4f5f7;--card:#fff;--text:#171717;--muted:#777;--border:#e2e5e9;--soft:#f8f9fb;--shadow:0 8px 28px rgba(0,0,0,.06)}
body.dark{--bg:#101010;--card:#191919;--text:#f4f4f4;--muted:#aaa;--border:#303030;--soft:#141414;--shadow:0 12px 35px rgba(0,0,0,.3)}
body{margin:0;font-family:Arial,"Segoe UI",sans-serif;background:var(--bg);color:var(--text)}a{text-decoration:none;color:inherit}.wrap{max-width:1180px;margin:auto;padding:18px 16px 70px}
.top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}.back{display:inline-flex;align-items:center;gap:7px;color:var(--muted);font-size:14px}.tools{display:flex;gap:8px}.tool{height:40px;padding:0 13px;border:1px solid var(--border);border-radius:10px;background:var(--card);color:var(--text);cursor:pointer}
.head{background:linear-gradient(135deg,#131313,#2a0f11);color:white;border-radius:18px;padding:24px;margin-bottom:18px;display:flex;justify-content:space-between;align-items:center;gap:14px}.head h1{margin:0 0 7px;font-size:27px}.head p{margin:0;color:#c7c7c7;line-height:1.7}.import-link{border:1px solid #ff5359;color:#fff;padding:11px 15px;border-radius:10px;white-space:nowrap}
.notice{padding:13px 15px;border-radius:11px;margin:0 0 15px}.success{background:#eaf8ef;color:#176b38;border:1px solid #bde6cb}.error{background:#fff0f0;color:#a51c22;border:1px solid #f2b9bc}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.card{background:var(--card);border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow);padding:19px}.card.full{grid-column:1/-1}.card h2{font-size:18px;margin:0 0 15px}.sub{color:var(--muted);font-size:12px;margin:-8px 0 16px;line-height:1.7}
.fields{display:grid;grid-template-columns:1fr 1fr;gap:13px}.field{display:flex;flex-direction:column;gap:7px}.field.full{grid-column:1/-1}.field label{font-size:13px;font-weight:700}.req{color:var(--red)}input,select,textarea{width:100%;border:1px solid var(--border);background:var(--card);color:var(--text);border-radius:10px;padding:11px 12px;font:inherit;outline:none}input:focus,select:focus,textarea:focus{border-color:var(--red);box-shadow:0 0 0 3px rgba(226,27,35,.08)}textarea{min-height:110px;resize:vertical}.hint{color:var(--muted);font-size:11px}
.type-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}.type{position:relative}.type input{position:absolute;opacity:0;pointer-events:none}.type label{height:88px;border:1px solid var(--border);border-radius:13px;background:var(--soft);display:flex;flex-direction:column;justify-content:center;align-items:center;gap:7px;cursor:pointer;text-align:center}.type label b{font-size:14px}.type label small{color:var(--muted);font-size:10px}.type input:checked+label{border:2px solid var(--red);background:rgba(226,27,35,.06);color:var(--red)}
.builder{display:none}.builder.active{display:block}.builder-head{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:12px}.btn{border:0;border-radius:10px;padding:10px 14px;cursor:pointer;font-weight:700}.btn.red{background:var(--red);color:#fff}.btn.dark{background:#151515;color:#fff}.btn.light{background:var(--soft);border:1px solid var(--border);color:var(--text)}.btn.danger{background:#fff0f0;color:#ad1d23}
.rows{display:grid;gap:10px}.row-card{border:1px solid var(--border);border-radius:13px;padding:13px;background:var(--soft)}.row-grid{display:grid;grid-template-columns:1.1fr 1.1fr .8fr .8fr .8fr auto;gap:9px;align-items:end}.row-grid.colors-only{grid-template-columns:1.1fr 1.1fr .8fr .8fr .8fr .8fr auto}.color-cell{display:flex;align-items:center;gap:7px}.color-cell input[type=color]{width:46px;height:43px;padding:3px;flex:none}.palette{display:flex;flex-wrap:wrap;gap:7px;margin-top:10px}.swatch{width:30px;height:30px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 0 1px #aaa;cursor:pointer}.swatch.active{box-shadow:0 0 0 3px var(--red)}
.size-chips{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}.size-chip{display:flex;align-items:center;gap:5px;background:var(--soft);border:1px solid var(--border);padding:6px 8px;border-radius:20px}.size-chip button{border:0;background:none;color:var(--red);cursor:pointer}
.matrix-wrap{overflow:auto}.matrix{width:100%;border-collapse:collapse;min-width:760px}.matrix th,.matrix td{padding:9px;border-bottom:1px solid var(--border);text-align:start;font-size:12px}.matrix th{color:var(--muted);background:var(--soft)}.matrix input{min-width:105px;padding:8px}.chip-color{display:inline-flex;align-items:center;gap:6px}.dot{width:15px;height:15px;border-radius:50%;border:1px solid #aaa}
.checks{display:flex;flex-wrap:wrap;gap:10px}.check{display:flex;align-items:center;gap:7px;border:1px solid var(--border);padding:9px 11px;border-radius:10px;background:var(--soft)}.check input{width:auto}
.images{display:grid;grid-template-columns:1fr 1fr;gap:13px}.preview{margin-top:8px;display:flex;gap:7px;flex-wrap:wrap}.preview img{width:74px;height:74px;object-fit:cover;border-radius:9px;border:1px solid var(--border)}
.footer{position:sticky;bottom:0;background:rgba(244,245,247,.94);backdrop-filter:blur(10px);padding:12px 0;margin-top:18px;display:flex;justify-content:flex-end;gap:10px;z-index:20}body.dark .footer{background:rgba(16,16,16,.94)}.save{min-width:200px;height:48px;font-size:15px}
.file-color{margin-top:9px}.file-color label{font-size:11px;color:var(--muted)}
.warehouse-box{margin-top:14px}.warehouse-table{width:100%;border-collapse:collapse;min-width:720px}.warehouse-table th,.warehouse-table td{padding:9px;border-bottom:1px solid var(--border);font-size:12px;text-align:start}.warehouse-table th{background:var(--soft);color:var(--muted)}.warehouse-table input{min-width:90px;padding:8px}.warehouse-total{font-weight:800;color:var(--red)}
.empty-box{text-align:center;padding:24px;color:var(--muted);border:1px dashed var(--border);border-radius:12px}
@media(max-width:850px){.grid{grid-template-columns:1fr}.card.full{grid-column:auto}.type-grid{grid-template-columns:1fr 1fr}.row-grid,.row-grid.colors-only{grid-template-columns:1fr 1fr}.row-grid .remove-wrap{grid-column:1/-1}.head{align-items:flex-start;flex-direction:column}.fields,.images{grid-template-columns:1fr}}
@media(max-width:520px){.wrap{padding:12px 11px 70px}.head{padding:19px}.head h1{font-size:22px}.type-grid{grid-template-columns:1fr 1fr}.type label{height:82px}.row-grid,.row-grid.colors-only{grid-template-columns:1fr}.save{width:100%}.footer{justify-content:stretch}}
</style>
</head>
<body>
<div class="wrap">
<div class="top">
    <a class="back" href="{{ route('admin.dashboard') }}">← العودة إلى لوحة الإدارة</a>
    <div class="tools">
        <button class="tool" id="theme" type="button">☾</button>
    </div>
</div>

<section class="head">
    <div>
        <h1>إضافة منتج يدويًا</h1>
        <p>أضيفي المنتج والصور والمخزون، ثم اختاري هل له ألوان أو مقاسات أو الاثنين معًا.</p>
    </div>
    <a class="import-link" href="{{ route('admin.products.import.form') }}">⇧ الاستيراد من Excel</a>
</section>

@if(session('success'))
    <div class="notice success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="notice error">
        <b>لم يتم الحفظ:</b>
        @foreach($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
    </div>
@endif

<form id="productForm" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
@csrf

<div class="grid">
<section class="card">
    <h2>بيانات المنتج</h2>
    <div class="fields">
        <div class="field">
            <label>اسم المنتج بالعربية <span class="req">*</span></label>
            <input name="name_ar" value="{{ old('name_ar') }}" required>
        </div>
        <div class="field">
            <label>اسم المنتج بالإنجليزية</label>
            <input name="name_en" value="{{ old('name_en') }}">
        </div>
        <div class="field">
            <label>SKU المنتج</label>
            <input id="productSku" name="sku" value="{{ old('sku') }}" placeholder="يمكن تركه فارغًا ليُنشأ تلقائيًا">
            <small class="hint">مثال: BAG-001</small>
        </div>
        <div class="field">
            <label>القسم</label>
            <select name="category_id">
                <option value="">بدون قسم</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string)old('category_id') === (string)$category->id)>
                        {{ $category->name_ar }} @if($category->name_en) / {{ $category->name_en }} @endif
                    </option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label>أو أنشئي قسمًا جديدًا</label>
            <input name="new_category_ar" value="{{ old('new_category_ar') }}" placeholder="مثال: إكسسوارات">
        </div>
        <div class="field">
            <label>اسم القسم بالإنجليزية</label>
            <input name="new_category_en" value="{{ old('new_category_en') }}" placeholder="Accessories">
        </div>
        <div class="field">
            <label>سعر البيع <span class="req">*</span></label>
            <input type="number" step="0.001" min="0" name="price" value="{{ old('price') }}" required>
        </div>
        <div class="field">
            <label>السعر قبل الخصم</label>
            <input type="number" step="0.001" min="0" name="compare_price" value="{{ old('compare_price') }}">
        </div>
        <div class="field">
            <label>سعر التكلفة</label>
            <input type="number" step="0.001" min="0" name="cost_price" value="{{ old('cost_price') }}">
        </div>
        <div class="field">
            <label>ترتيب العرض</label>
            <input type="number" min="0" name="sort_order" value="{{ old('sort_order',0) }}">
        </div>
        <div class="field full">
            <label>الوصف بالعربية</label>
            <textarea name="description_ar">{{ old('description_ar') }}</textarea>
        </div>
        <div class="field full">
            <label>الوصف بالإنجليزية</label>
            <textarea name="description_en">{{ old('description_en') }}</textarea>
        </div>
    </div>
</section>

<section class="card">
    <h2>صور المنتج</h2>
    <div class="images">
        <div class="field">
            <label>الصورة الرئيسية</label>
            <input id="primaryImage" type="file" name="primary_image" accept="image/jpeg,image/png,image/webp">
            <small class="hint">JPG / PNG / WEBP، حتى 6MB</small>
            <div class="preview" id="primaryPreview"></div>
        </div>
        <div class="field">
            <label>صور إضافية</label>
            <input id="galleryImages" type="file" name="gallery_images[]" multiple accept="image/jpeg,image/png,image/webp">
            <small class="hint">حتى 8 صور</small>
            <div class="preview" id="galleryPreview"></div>
        </div>
    </div>

    <h2 style="margin-top:22px">حالة المنتج</h2>
    <div class="checks">
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',true))> نشط</label>
        <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))> مميز</label>
        <label class="check"><input type="checkbox" name="is_new" value="1" @checked(old('is_new'))> وصل حديثًا</label>
        <label class="check"><input type="checkbox" name="is_best_seller" value="1" @checked(old('is_best_seller'))> الأكثر مبيعًا</label>
    </div>
</section>

<section class="card full">
    <h2>نوع خيارات المنتج</h2>
    <p class="sub">اختاري طريقة واحدة. الحقول التي تحتاجينها فقط ستظهر لك.</p>

    @php($oldType = old('option_type','simple'))
    <div class="type-grid">
        <div class="type"><input id="typeSimple" type="radio" name="option_type" value="simple" @checked($oldType==='simple')><label for="typeSimple"><b>منتج بسيط</b><small>بدون لون أو مقاس</small></label></div>
        <div class="type"><input id="typeColors" type="radio" name="option_type" value="colors" @checked($oldType==='colors')><label for="typeColors"><b>ألوان</b><small>كل لون له مخزونه</small></label></div>
        <div class="type"><input id="typeSizes" type="radio" name="option_type" value="sizes" @checked($oldType==='sizes')><label for="typeSizes"><b>مقاسات</b><small>كل مقاس له مخزونه</small></label></div>
        <div class="type"><input id="typeBoth" type="radio" name="option_type" value="color_size" @checked($oldType==='color_size')><label for="typeBoth"><b>ألوان + مقاسات</b><small>مخزون لكل تركيبة</small></label></div>
    </div>
</section>

<section class="card full builder" id="simpleBuilder">
    <h2>المخزون</h2>
    <div class="fields">
        <div class="field">
            <label>الكمية المتوفرة</label>
            <input type="number" min="0" name="simple_stock" value="{{ old('simple_stock',0) }}">
        </div>
        <div class="field">
            <label>SKU الخيار</label>
            <input name="simple_variant_sku" value="{{ old('simple_variant_sku') }}" placeholder="اختياري">
        </div>
    </div>
</section>

<section class="card full builder" id="colorsBuilder">
    <div class="builder-head">
        <div><h2>الألوان</h2><p class="sub" style="margin:4px 0 0">اختاري من لوحة الألوان أو استخدمي منتقي اللون.</p></div>
        <button class="btn red" id="addColor" type="button">+ إضافة لون</button>
    </div>
    <div class="palette" id="palette"></div>
    <div class="rows" id="colorRows" style="margin-top:14px"></div>
</section>

<section class="card full builder" id="sizesBuilder">
    <div class="builder-head">
        <div><h2>المقاسات</h2><p class="sub" style="margin:4px 0 0">يمكن استخدام أرقام الأحذية أو S / M / L وغيرها.</p></div>
        <button class="btn red" id="addSize" type="button">+ إضافة مقاس</button>
    </div>
    <div class="rows" id="sizeRows"></div>
</section>

<section class="card full builder" id="matrixBuilder">
    <h2>مخزون وسعر كل تركيبة</h2>
    <p class="sub">يتم إنشاء الجدول تلقائيًا من الألوان والمقاسات. السعر الاختياري يترك فارغًا لاستخدام سعر المنتج الأساسي.</p>
    <div class="matrix-wrap"><table class="matrix"><thead><tr><th>اللون</th><th>المقاس</th><th>SKU</th><th>السعر</th><th>المخزون</th></tr></thead><tbody id="matrixBody"></tbody></table></div>
</section>

</div>

<section class="card full warehouse-box">
    <h2>توزيع المخزون على المخازن</h2>
    <p class="sub">اختياري. إذا تركتِ التوزيع فارغًا، توضع كمية الخيار في المخزن الافتراضي. لكل لون/مقاس كمية مستقلة، ويمكن تحديد حد تنبيه انخفاض المخزون.</p>
    @if($warehouses->isEmpty())
        <div class="empty-box">لا يوجد مخزن فعال. أضيفي مخزنًا أولًا من إدارة المخازن.</div>
    @else
        <div class="matrix-wrap">
            <table class="warehouse-table">
                <thead><tr><th>الخيار</th>@foreach($warehouses as $warehouse)<th>{{ $warehouse->name }} @if($warehouse->is_default)★@endif</th>@endforeach<th>الإجمالي</th><th>تنبيه عند</th></tr></thead>
                <tbody id="warehouseBody"></tbody>
            </table>
        </div>
        <div class="hint" style="margin-top:8px">مثال: أسود + 36 يمكن أن يكون 3 في المخزن الرئيسي و2 في فرع آخر. الإجمالي يصبح 5 لهذا الخيار فقط.</div>
    @endif
</section>

<input type="hidden" name="warehouse_stocks_json" id="warehouseStocksJson" value="{{ old('warehouse_stocks_json') }}">

<input type="hidden" name="variants_json" id="variantsJson" value="{{ old('variants_json') }}">

<div class="footer">
    <a class="btn light" href="{{ route('admin.dashboard') }}">إلغاء</a>
    <button class="btn red save" type="submit">✓ حفظ المنتج</button>
</div>
</form>
</div>

<script>
const qs=s=>document.querySelector(s), qsa=s=>[...document.querySelectorAll(s)];
let theme=localStorage.adminTheme||'light';
function applyTheme(){document.body.classList.toggle('dark',theme==='dark');qs('#theme').textContent=theme==='dark'?'☀':'☾'}
qs('#theme').onclick=()=>{theme=theme==='dark'?'light':'dark';localStorage.adminTheme=theme;applyTheme()};applyTheme();

const presets=[
['أسود','Black','#111111'],['أبيض','White','#FFFFFF'],['أحمر','Red','#E21B23'],['وردي','Pink','#F4A7B9'],
['بيج','Beige','#D8C3A5'],['بني','Brown','#6F4E37'],['كحلي','Navy','#18234A'],['أزرق','Blue','#2D6CDF'],
['أخضر','Green','#2F8F55'],['رمادي','Gray','#8C8C8C'],['ذهبي','Gold','#C9A227'],['فضي','Silver','#C0C0C0']
];
const palette=qs('#palette');
presets.forEach(([ar,en,hex])=>{
    const b=document.createElement('button');b.type='button';b.className='swatch';b.style.background=hex;b.title=`${ar} / ${en} ${hex}`;
    b.onclick=()=>addColorRow({name_ar:ar,name_en:en,color_code:hex});palette.appendChild(b);
});

const warehouses=@json($warehouses->map(fn($w)=>['id'=>$w->id,'name'=>$w->name,'is_default'=>(bool)$w->is_default])->values());
let warehouseState={variants:{},reorder_levels:{}};
const oldWarehousePayload=@json(old('warehouse_stocks_json'));
if(oldWarehousePayload){try{warehouseState=JSON.parse(oldWarehousePayload)||warehouseState}catch(_){}}

let colorCounter=0,sizeCounter=0;
const colorRows=qs('#colorRows'), sizeRows=qs('#sizeRows'), matrixBody=qs('#matrixBody');

function esc(v=''){return String(v).replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]))}
function nextColorId(){return 'c'+(++colorCounter)}
function nextSizeId(){return 's'+(++sizeCounter)}

function addColorRow(data={}){
    const id=data.id||nextColorId(); const row=document.createElement('div');row.className='row-card color-row';row.dataset.id=id;
    row.innerHTML=`<div class="row-grid">
      <div class="field"><label>اسم اللون بالعربية</label><input class="color-ar" value="${esc(data.name_ar||'')}" placeholder="أسود"></div>
      <div class="field"><label>English</label><input class="color-en" value="${esc(data.name_en||'')}" placeholder="Black"></div>
      <div class="field"><label>اللون</label><div class="color-cell"><input class="color-picker" type="color" value="${esc(data.color_code||'#111111')}"><input class="color-code" value="${esc(data.color_code||'#111111')}" maxlength="7"></div></div>
      <div class="field variant-only"><label>السعر</label><input class="color-price" type="number" step="0.001" min="0" value="${esc(data.price??'')}"></div>
      <div class="field variant-only"><label>المخزون</label><input class="color-stock" type="number" min="0" value="${esc(data.stock??0)}"></div>
      <div class="field variant-only"><label>SKU</label><input class="color-sku" value="${esc(data.sku||'')}" placeholder="تلقائي"></div>
      <div class="remove-wrap"><button class="btn danger remove-color" type="button">حذف</button></div>
    </div>
    <div class="file-color"><label>صورة خاصة بهذا اللون (اختياري)</label><input type="file" name="color_images[${id}]" accept="image/jpeg,image/png,image/webp"></div>`;
    colorRows.appendChild(row);
    const picker=row.querySelector('.color-picker'), code=row.querySelector('.color-code');
    picker.oninput=()=>{code.value=picker.value.toUpperCase();buildMatrix()};
    code.oninput=()=>{if(/^#[0-9a-f]{6}$/i.test(code.value)){picker.value=code.value;buildMatrix()}};
    row.querySelector('.remove-color').onclick=()=>{row.remove();buildMatrix();buildWarehouseTable()};
    row.querySelectorAll('input').forEach(i=>i.addEventListener('input',()=>{buildMatrix();setTimeout(buildWarehouseTable,0)}));
    buildMatrix();
}
function addSizeRow(data={}){
    const id=data.id||nextSizeId();const row=document.createElement('div');row.className='row-card size-row';row.dataset.id=id;
    row.innerHTML=`<div class="row-grid">
      <div class="field"><label>المقاس</label><input class="size-value" value="${esc(data.size||'')}" placeholder="مثال: 38 أو M"></div>
      <div class="field variant-only"><label>السعر</label><input class="size-price" type="number" step="0.001" min="0" value="${esc(data.price??'')}"></div>
      <div class="field variant-only"><label>المخزون</label><input class="size-stock" type="number" min="0" value="${esc(data.stock??0)}"></div>
      <div class="field variant-only"><label>SKU</label><input class="size-sku" value="${esc(data.sku||'')}" placeholder="تلقائي"></div>
      <div class="remove-wrap"><button class="btn danger remove-size" type="button">حذف</button></div>
    </div>`;
    sizeRows.appendChild(row);
    row.querySelector('.remove-size').onclick=()=>{row.remove();buildMatrix();buildWarehouseTable()};
    row.querySelectorAll('input').forEach(i=>i.addEventListener('input',()=>{buildMatrix();setTimeout(buildWarehouseTable,0)}));
    buildMatrix();
}
qs('#addColor').onclick=()=>addColorRow();
qs('#addSize').onclick=()=>addSizeRow();

function currentType(){return qs('input[name=option_type]:checked').value}
function colorData(){
 return qsa('.color-row').map(r=>({id:r.dataset.id,name_ar:r.querySelector('.color-ar').value.trim(),name_en:r.querySelector('.color-en').value.trim(),color_code:r.querySelector('.color-code').value.trim(),price:r.querySelector('.color-price')?.value||'',stock:r.querySelector('.color-stock')?.value||0,sku:r.querySelector('.color-sku')?.value||''}));
}
function sizeData(){
 return qsa('.size-row').map(r=>({id:r.dataset.id,size:r.querySelector('.size-value').value.trim(),price:r.querySelector('.size-price')?.value||'',stock:r.querySelector('.size-stock')?.value||0,sku:r.querySelector('.size-sku')?.value||''}));
}
const matrixState={};
function matrixKey(c,s){return `${c}__${s}`}
function buildMatrix(){
 const type=currentType(), colors=colorData(), sizes=sizeData();
 qsa('.variant-only').forEach(el=>el.style.display=(type==='color_size'?'none':''));
 qs('#matrixBuilder').classList.toggle('active',type==='color_size');
 if(type!=='color_size') return;
 qsa('#matrixBody tr').forEach(tr=>{
   matrixState[tr.dataset.key]={sku:tr.querySelector('.m-sku').value,price:tr.querySelector('.m-price').value,stock:tr.querySelector('.m-stock').value};
 });
 matrixBody.innerHTML='';
 colors.filter(c=>c.name_ar||c.name_en).forEach(c=>sizes.filter(s=>s.size).forEach(s=>{
   const key=matrixKey(c.id,s.id),st=matrixState[key]||{};const tr=document.createElement('tr');tr.dataset.key=key;
   tr.innerHTML=`<td><span class="chip-color"><span class="dot" style="background:${esc(c.color_code||'#111')}"></span>${esc(c.name_ar||c.name_en)}</span></td>
   <td>${esc(s.size)}</td><td><input class="m-sku" value="${esc(st.sku||'')}" placeholder="تلقائي"></td>
   <td><input class="m-price" type="number" step="0.001" min="0" value="${esc(st.price||'')}"></td>
   <td><input class="m-stock" type="number" min="0" value="${esc(st.stock??0)}"></td>`;
   matrixBody.appendChild(tr);
 }));
}
function applyType(){
 const t=currentType();
 qs('#simpleBuilder').classList.toggle('active',t==='simple');
 qs('#colorsBuilder').classList.toggle('active',t==='colors'||t==='color_size');
 qs('#sizesBuilder').classList.toggle('active',t==='sizes'||t==='color_size');
 if((t==='colors'||t==='color_size')&&!qsa('.color-row').length)addColorRow();
 if((t==='sizes'||t==='color_size')&&!qsa('.size-row').length)addSizeRow();
 buildMatrix();
 setTimeout(buildWarehouseTable,0);
}
qsa('input[name=option_type]').forEach(r=>r.onchange=applyType);
qs('[name=simple_stock]')?.addEventListener('input',buildWarehouseTable);

function makePayload(){
 const t=currentType(), colors=colorData(), sizes=sizeData();let variants=[];
 if(t==='colors'){
   variants=colors.filter(c=>c.name_ar||c.name_en).map(c=>({variant_key:c.id,color_id:c.id,color_name_ar:c.name_ar,color_name_en:c.name_en,color_code:c.color_code,size:null,sku:c.sku,price:c.price,stock:c.stock}));
 }else if(t==='sizes'){
   variants=sizes.filter(s=>s.size).map(s=>({variant_key:s.id,color_id:null,color_name_ar:null,color_name_en:null,color_code:null,size:s.size,sku:s.sku,price:s.price,stock:s.stock}));
 }else if(t==='color_size'){
   const cMap=Object.fromEntries(colors.map(c=>[c.id,c])),sMap=Object.fromEntries(sizes.map(s=>[s.id,s]));
   qsa('#matrixBody tr').forEach(tr=>{const [cid,sid]=tr.dataset.key.split('__'),c=cMap[cid],s=sMap[sid];if(!c||!s)return;
      variants.push({variant_key:matrixKey(cid,sid),color_id:cid,color_name_ar:c.name_ar,color_name_en:c.name_en,color_code:c.color_code,size:s.size,sku:tr.querySelector('.m-sku').value,price:tr.querySelector('.m-price').value,stock:tr.querySelector('.m-stock').value});
   });
 }
 return {option_type:t,colors,sizes,variants};
}

function currentVariantRows(){
 const t=currentType();
 if(t==='simple') return [{variant_key:'simple',label:'منتج بسيط',stock:document.querySelector('[name=simple_stock]')?.value||0}];
 return makePayload().variants.map(v=>({
   variant_key:v.variant_key,
   label:[v.color_name_ar||v.color_name_en,v.size?('مقاس '+v.size):''].filter(Boolean).join(' + ')||'خيار',
   stock:v.stock||0
 }));
}
function captureWarehouseState(){
 qsa('#warehouseBody tr').forEach(tr=>{
   const key=tr.dataset.key;if(!key)return;
   warehouseState.variants[key]=warehouseState.variants[key]||{};
   tr.querySelectorAll('[data-warehouse-id]').forEach(inp=>warehouseState.variants[key][inp.dataset.warehouseId]=inp.value);
   warehouseState.reorder_levels[key]=tr.querySelector('.reorder-level')?.value||0;
 });
}
function buildWarehouseTable(){
 const body=qs('#warehouseBody');if(!body)return;
 captureWarehouseState(); body.innerHTML='';
 currentVariantRows().forEach(v=>{
   const tr=document.createElement('tr');tr.dataset.key=v.variant_key;
   const saved=warehouseState.variants[v.variant_key]||{};
   let cells=`<td><b>${esc(v.label)}</b></td>`;
   warehouses.forEach(w=>{const val=saved[w.id]??'';cells+=`<td><input type="number" min="0" data-warehouse-id="${w.id}" value="${esc(val)}" placeholder="0"></td>`});
   cells+=`<td class="warehouse-total">0</td><td><input class="reorder-level" type="number" min="0" value="${esc(warehouseState.reorder_levels[v.variant_key]??0)}" placeholder="0"></td>`;
   tr.innerHTML=cells;body.appendChild(tr);
   const sync=()=>{let total=0;tr.querySelectorAll('[data-warehouse-id]').forEach(i=>{if(i.value!=='')total+=Math.max(0,Number(i.value)||0)});tr.querySelector('.warehouse-total').textContent=total;captureWarehouseState()};
   tr.querySelectorAll('input').forEach(i=>i.addEventListener('input',sync));sync();
 });
}

qs('#productForm').addEventListener('submit',e=>{
 const payload=makePayload();qs('#variantsJson').value=JSON.stringify(payload);captureWarehouseState();qs('#warehouseStocksJson').value=JSON.stringify(warehouseState);
 if(currentType()!=='simple'&&!payload.variants.length){e.preventDefault();alert('أضيفي لونًا أو مقاسًا واحدًا على الأقل.');}
});

function previewFiles(input,box){
 box.innerHTML='';[...(input.files||[])].slice(0,10).forEach(f=>{const img=document.createElement('img');img.src=URL.createObjectURL(f);box.appendChild(img)});
}
qs('#primaryImage').onchange=e=>previewFiles(e.target,qs('#primaryPreview'));
qs('#galleryImages').onchange=e=>previewFiles(e.target,qs('#galleryPreview'));

const oldPayload=@json(old('variants_json'));
if(oldPayload){
 try{
   const p=JSON.parse(oldPayload);
   (p.colors||[]).forEach(c=>addColorRow(c));
   (p.sizes||[]).forEach(s=>addSizeRow(s));
   setTimeout(()=>{(p.variants||[]).forEach(v=>{
     if(v.color_id&&v.size){
       const sid=(p.sizes||[]).find(s=>s.size===v.size)?.id;
       if(sid)matrixState[matrixKey(v.color_id,sid)]={sku:v.sku||'',price:v.price||'',stock:v.stock??0};
     }
   });buildMatrix()},0);
 }catch(_){}
}
applyType();
setTimeout(buildWarehouseTable,0);
</script>
</body>
</html>
