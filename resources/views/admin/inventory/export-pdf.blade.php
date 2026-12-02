<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><title>تقرير المخزون - لمسة أنوثة</title>
<style>
body{font-family:Arial,sans-serif;color:#222;margin:25px}h1{margin-bottom:5px}.muted{color:#666}
.cards{display:flex;gap:12px;margin:20px 0}.card{flex:1;border:1px solid #ddd;border-radius:8px;padding:12px}.card b{display:block;font-size:20px;margin-top:8px}
table{width:100%;border-collapse:collapse;font-size:12px}th,td{border:1px solid #ddd;padding:8px;text-align:right}th{background:#f1f4f8}
.actions{margin-bottom:18px}button{padding:9px 16px}@media print{.actions{display:none}body{margin:10mm}}
</style></head><body>
<div class="actions"><button onclick="window.print()">طباعة / حفظ PDF</button></div>
<h1>تقرير المخزون — لمسة أنوثة</h1><p class="muted">تاريخ التقرير: {{ now()->format('Y-m-d H:i') }}</p>
<div class="cards">
<div class="card">إجمالي القطع<b>{{ number_format($totals['units']) }}</b></div>
<div class="card">قيمة التكلفة<b>{{ number_format($totals['cost'],3) }} ر.ع</b></div>
<div class="card">قيمة البيع<b>{{ number_format($totals['selling'],3) }} ر.ع</b></div>
<div class="card">الهامش المتوقع<b>{{ number_format($totals['selling']-$totals['cost'],3) }} ر.ع</b></div>
</div>
<table><thead><tr><th>المنتج</th><th>SKU</th><th>اللون</th><th>المقاس</th><th>الكمية</th><th>تكلفة الوحدة</th><th>قيمة التكلفة</th><th>سعر البيع</th><th>قيمة البيع</th></tr></thead><tbody>
@foreach($variants as $variant)
@php
$qty=(int)($variant->stock_quantity??0);
$cost=(float)($variant->product->cost_price??0);
$price=(float)($variant->effective_price??$variant->price??$variant->product->price??0);
@endphp
<tr><td>{{ $variant->product->name_ar??'منتج' }}</td><td>{{ $variant->sku }}</td><td>{{ $variant->color_name_ar }}</td><td>{{ $variant->size }}</td><td>{{ $qty }}</td><td>{{ number_format($cost,3) }}</td><td>{{ number_format($qty*$cost,3) }}</td><td>{{ number_format($price,3) }}</td><td>{{ number_format($qty*$price,3) }}</td></tr>
@endforeach
</tbody></table></body></html>