<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>الأوامر الجماعية للمنتجات</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,"Segoe UI",sans-serif;background:#f5f5f7;color:#171717}
a{text-decoration:none;color:inherit}
button,input,select{font:inherit}
.wrap{width:min(1250px,95%);margin:24px auto 70px}
.top{display:flex;justify-content:space-between;gap:12px;align-items:flex-start;flex-wrap:wrap}
h1{margin:6px 0;font-size:32px}
.muted{color:#777}
.card{background:#fff;border:1px solid #e2e2e2;border-radius:16px;padding:16px;margin-top:16px}
.grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
.field label{display:block;font-size:12px;color:#666;margin-bottom:5px}
input,select{width:100%;border:1px solid #ddd;border-radius:10px;padding:11px;background:#fff}
.btn{border:0;border-radius:10px;padding:11px 14px;background:#ed1c24;color:#fff;font-weight:700;cursor:pointer}
.btn.dark{background:#171717}
.btn.soft{background:#f1f1f1;color:#171717}
.notice{background:#e9f8ef;color:#136c40;padding:12px;border-radius:10px;margin-top:12px}
.error{background:#fff0f0;color:#9b1c1c}
.variants{margin-top:12px;border:1px solid #eee;border-radius:12px;overflow:hidden}
.variant{display:grid;grid-template-columns:45px 1.2fr .8fr .8fr .7fr;gap:8px;align-items:center;padding:10px;border-bottom:1px solid #eee;font-size:12px}
.variant:last-child{border-bottom:0}
.preset-row,.history-row{display:grid;grid-template-columns:1.2fr 1fr .7fr .9fr .6fr auto;gap:8px;align-items:end;margin-top:8px}
.quick{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px}
.quick button{border:1px solid #ddd;background:#fff;border-radius:999px;padding:8px 12px;cursor:pointer}
.quick button.off{opacity:.45}
.table-wrap{overflow:auto}
table{width:100%;border-collapse:collapse;min-width:760px}
th,td{padding:10px;border-bottom:1px solid #eee;text-align:right;font-size:12px}
th{background:#f7f7f8;color:#666}
.actions{display:flex;gap:6px;flex-wrap:wrap}
@media(max-width:800px){
  .grid{grid-template-columns:1fr 1fr}
  .variant{grid-template-columns:40px 1fr .7fr}
  .variant .hide-mobile{display:none}
  .preset-row{grid-template-columns:1fr 1fr}
  .history-row{grid-template-columns:1fr}
}
</style>
</head>
<body>
<div class="wrap">
  <div class="top">
    <div>
      <a class="muted" href="{{ route('admin.products.manage') }}">← إدارة المنتجات</a>
      <h1>⚡ الأوامر الجماعية</h1>
      <div class="muted">عدّلي الأسعار أو المخزون أو حالة الخيارات دفعة واحدة، مع سجل وتراجع.</div>
    </div>
  </div>

  @if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
  @if($errors->any())
    <div class="notice error">
      @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
  @endif

  <section class="card">
    <form method="GET">
      <div class="field">
        <label>المنتج</label>
        <select name="product_id" onchange="this.form.submit()">
          <option value="">اختر المنتج</option>
          @foreach($products as $product)
            <option value="{{ $product->id }}" @selected($selectedProduct && $selectedProduct->id === $product->id)>
              {{ $product->name_ar }} {{ $product->sku ? ' - '.$product->sku : '' }}
            </option>
          @endforeach
        </select>
      </div>
    </form>
  </section>

  @if($selectedProduct)
  <section class="card">
    <h2 style="margin-top:0">تنفيذ أمر على {{ $selectedProduct->name_ar }}</h2>

    @if($presets->where('is_active', true)->count())
      <div class="muted">أوامر محفوظة سريعة</div>
      <div class="quick">
        @foreach($presets->where('is_active', true) as $preset)
          <button type="button"
                  data-preset
                  data-action="{{ $preset->action }}"
                  data-value="{{ $preset->default_value }}"
                  data-warehouse="{{ $preset->warehouse_id }}">
            ⭐ {{ $preset->name }}
          </button>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('admin.products.bulk.apply') }}" id="bulkForm">
      @csrf
      <input type="hidden" name="product_id" value="{{ $selectedProduct->id }}">

      <div class="grid" style="margin-top:14px">
        <div class="field">
          <label>الأمر</label>
          <select name="action" id="bulkAction" required>
            <option value="">اختر الأمر</option>
            <option value="price_set">تعيين السعر</option>
            <option value="price_add">زيادة السعر بمبلغ</option>
            <option value="price_sub">خفض السعر بمبلغ</option>
            <option value="price_up_percent">زيادة السعر بنسبة %</option>
            <option value="price_down_percent">خفض السعر بنسبة %</option>
            <option value="sale_set">تعيين سعر تخفيض مباشر</option>
            <option value="stock_set">تعيين المخزون</option>
            <option value="stock_add">إضافة للمخزون</option>
            <option value="stock_sub">خصم من المخزون</option>
            <option value="status_on">تفعيل الخيارات</option>
            <option value="status_off">إيقاف الخيارات</option>
          </select>
        </div>

        <div class="field" id="valueField">
          <label>القيمة</label>
          <input type="number" step="0.001" name="value" id="bulkValue" placeholder="مثال 2.500 أو 10">
        </div>

        <div class="field" id="warehouseField">
          <label>المخزن</label>
          <select name="warehouse_id" id="bulkWarehouse">
            <option value="">اختر المخزن</option>
            @foreach($warehouses as $warehouse)
              <option value="{{ $warehouse->id }}">
                {{ $warehouse->name }} {{ $warehouse->is_default ? '★' : '' }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="field" style="display:flex;align-items:end">
          <button class="btn" type="submit" style="width:100%">معاينة وتنفيذ</button>
        </div>
      </div>

      <div class="variants">
        <div class="variant" style="background:#f7f7f8;font-weight:700">
          <div><input type="checkbox" id="checkAll" checked></div>
          <div>الخيار</div>
          <div>السعر</div>
          <div class="hide-mobile">المخزون الكلي</div>
          <div class="hide-mobile">الحالة</div>
        </div>

        @forelse($variants as $variant)
          <label class="variant">
            <div>
              <input type="checkbox" name="variant_ids[]" value="{{ $variant->id }}" checked>
            </div>
            <div>
              {{ $variant->color_name_ar ?: '—' }}
              {{ $variant->size ? ' / '.$variant->size : '' }}
              <div class="muted">{{ $variant->sku ?: 'بدون SKU' }}</div>
            </div>
            <div>{{ $variant->price !== null ? number_format((float)$variant->price,3) : '—' }}</div>
            <div class="hide-mobile">{{ (int)($variant->stock_quantity ?? 0) }}</div>
            <div class="hide-mobile">{{ $variant->is_active ? 'فعال' : 'متوقف' }}</div>
          </label>
        @empty
          <div style="padding:20px">لا توجد خيارات لهذا المنتج.</div>
        @endforelse
      </div>
    </form>
  </section>
  @endif

  <section class="card">
    <h2 style="margin-top:0">إدارة الأوامر المحفوظة</h2>

    <form class="preset-row" method="POST" action="{{ route('admin.products.bulk.presets.store') }}">
      @csrf
      <div class="field"><label>اسم الأمر</label><input name="name" required placeholder="مثال: خصم نهاية الأسبوع"></div>
      <div class="field">
        <label>نوع الأمر</label>
        <select name="action" required>
          <option value="price_set">تعيين السعر</option>
          <option value="price_add">زيادة السعر</option>
          <option value="price_sub">خفض السعر</option>
          <option value="price_up_percent">زيادة %</option>
          <option value="price_down_percent">خفض %</option>
          <option value="sale_set">سعر تخفيض مباشر</option>
          <option value="stock_set">تعيين المخزون</option>
          <option value="stock_add">إضافة مخزون</option>
          <option value="stock_sub">خصم مخزون</option>
          <option value="status_on">تفعيل</option>
          <option value="status_off">إيقاف</option>
        </select>
      </div>
      <div class="field"><label>القيمة الافتراضية</label><input type="number" step="0.001" name="default_value"></div>
      <div class="field">
        <label>المخزن الافتراضي</label>
        <select name="warehouse_id">
          <option value="">بدون</option>
          @foreach($warehouses as $warehouse)<option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>@endforeach
        </select>
      </div>
      <div class="field"><label>الترتيب</label><input type="number" min="0" name="sort_order" value="0"></div>
      <button class="btn" type="submit">+ إضافة</button>
    </form>

    @foreach($presets as $preset)
      <form class="preset-row" method="POST" action="{{ route('admin.products.bulk.presets.update', $preset) }}">
        @csrf
        @method('PATCH')
        <div class="field"><label>الاسم</label><input name="name" value="{{ $preset->name }}" required></div>
        <div class="field">
          <label>النوع</label>
          <select name="action">
            @foreach([
              'price_set'=>'تعيين السعر','price_add'=>'زيادة السعر','price_sub'=>'خفض السعر',
              'price_up_percent'=>'زيادة %','price_down_percent'=>'خفض %','sale_set'=>'سعر تخفيض مباشر',
              'stock_set'=>'تعيين المخزون','stock_add'=>'إضافة مخزون','stock_sub'=>'خصم مخزون',
              'status_on'=>'تفعيل','status_off'=>'إيقاف'
            ] as $key=>$label)
              <option value="{{ $key }}" @selected($preset->action===$key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="field"><label>القيمة</label><input type="number" step="0.001" name="default_value" value="{{ $preset->default_value }}"></div>
        <div class="field">
          <label>المخزن</label>
          <select name="warehouse_id">
            <option value="">بدون</option>
            @foreach($warehouses as $warehouse)
              <option value="{{ $warehouse->id }}" @selected((int)$preset->warehouse_id===(int)$warehouse->id)>{{ $warehouse->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field"><label>الترتيب</label><input type="number" min="0" name="sort_order" value="{{ $preset->sort_order }}"></div>
        <div class="actions">
          <button class="btn dark" type="submit">حفظ</button>
        </div>
      </form>
      <form method="POST" action="{{ route('admin.products.bulk.presets.toggle', $preset) }}" style="margin-top:5px">
        @csrf
        @method('PATCH')
        <button class="btn soft" type="submit">{{ $preset->is_active ? 'إيقاف الأمر' : 'تفعيل الأمر' }}</button>
      </form>
    @endforeach
  </section>

  <section class="card">
    <h2 style="margin-top:0">آخر العمليات</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>المرجع</th><th>الأمر</th><th>عدد الخيارات</th><th>القيمة</th><th>التاريخ</th><th></th></tr></thead>
        <tbody>
        @forelse($runs as $run)
          <tr>
            <td>{{ $run->reference }}</td>
            <td>{{ $run->action }}</td>
            <td>{{ $run->variant_count }}</td>
            <td>{{ $run->value ?? '—' }}</td>
            <td>{{ $run->created_at }}</td>
            <td>
              @if(!$run->undone_at)
                <form method="POST" action="{{ route('admin.products.bulk.undo', $run) }}" onsubmit="return confirm('سيتم إرجاع القيم السابقة لهذه العملية. متابعة؟')">
                  @csrf
                  @method('PATCH')
                  <button class="btn soft" type="submit">↩ تراجع</button>
                </form>
              @else
                <span class="muted">تم التراجع</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="6">لا توجد عمليات بعد.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

<script>
(() => {
  const form = document.getElementById('bulkForm');
  if (!form) return;

  const action = document.getElementById('bulkAction');
  const value = document.getElementById('bulkValue');
  const warehouse = document.getElementById('bulkWarehouse');
  const checkAll = document.getElementById('checkAll');
  const checks = () => [...form.querySelectorAll('input[name="variant_ids[]"]')];

  checkAll?.addEventListener('change', () => checks().forEach(c => c.checked = checkAll.checked));

  document.querySelectorAll('[data-preset]').forEach(btn => {
    btn.addEventListener('click', () => {
      action.value = btn.dataset.action || '';
      value.value = btn.dataset.value || '';
      warehouse.value = btn.dataset.warehouse || '';
      action.dispatchEvent(new Event('change'));
      form.scrollIntoView({behavior:'smooth', block:'start'});
    });
  });

  action.addEventListener('change', () => {
    const a = action.value;
    const noValue = ['status_on','status_off'].includes(a);
    const stock = a.startsWith('stock_');
    document.getElementById('valueField').style.display = noValue ? 'none' : '';
    document.getElementById('warehouseField').style.display = stock ? '' : 'none';
  });
  action.dispatchEvent(new Event('change'));

  form.addEventListener('submit', e => {
    const selected = checks().filter(c => c.checked).length;
    if (!selected) {
      e.preventDefault();
      alert('اختر خيارًا واحدًا على الأقل.');
      return;
    }
    const label = action.options[action.selectedIndex]?.text || 'الأمر';
    const val = ['status_on','status_off'].includes(action.value) ? '' : ` بقيمة ${value.value || 0}`;
    if (!confirm(`سيتم تنفيذ "${label}"${val} على ${selected} خيارًا.\n\nمتابعة؟`)) {
      e.preventDefault();
    }
  });
})();
</script>
</body>
</html>
