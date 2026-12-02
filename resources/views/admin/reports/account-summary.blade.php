<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>ملخص الحساب | لمسة أنوثة</title>
<link rel="icon" href="{{ asset('images/logo.jpeg') }}">
<style>
*{box-sizing:border-box;margin:0;padding:0}:root{--r:#ed1c24;--bg:#f5f6f8;--c:#fff;--t:#171717;--m:#777;--b:#e5e7eb;--g:#12824c;--s:0 10px 30px rgba(0,0,0,.07)}
body.dark{--bg:#101010;--c:#191919;--t:#f5f5f5;--m:#aaa;--b:#303030}body{font-family:Arial,"Segoe UI",sans-serif;background:var(--bg);color:var(--t)}
a{text-decoration:none;color:inherit}button,input{font:inherit}.app{min-height:100vh;display:grid;grid-template-columns:250px 1fr}.side{background:#0b0b0c;color:#eee;padding:18px 13px}.logo{height:95px;display:flex;align-items:center;justify-content:center;border-bottom:1px solid #292929;margin-bottom:15px}.logo img{width:205px;height:82px;object-fit:contain}.nav a{display:flex;gap:10px;padding:12px;border-radius:9px;margin:3px 0;font-size:13px}.nav a:hover,.nav a.active{background:var(--r);color:#fff}.main{min-width:0}.top{height:74px;padding:0 3%;display:flex;align-items:center;justify-content:space-between;background:var(--c);border-bottom:1px solid var(--b)}.tool,.btn{height:42px;padding:0 14px;border:1px solid var(--b);border-radius:9px;background:var(--c);color:var(--t);display:inline-flex;align-items:center;justify-content:center;cursor:pointer}.content{padding:24px 3% 55px;max-width:1500px;margin:auto}.head{display:flex;justify-content:space-between;gap:12px;margin-bottom:18px}.head p{font-size:12px;color:var(--m);margin-top:5px}.actions{display:flex;gap:8px}.filters{display:grid;grid-template-columns:1fr 1fr auto auto;gap:9px;background:var(--c);padding:14px;border:1px solid var(--b);border-radius:14px;box-shadow:var(--s);margin-bottom:16px}.filters input{height:43px;border:1px solid var(--b);border-radius:9px;background:var(--bg);color:var(--t);padding:0 11px}.btn.red{background:var(--r);border-color:var(--r);color:#fff}.stats,.payments{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px}.stat,.pay{background:var(--c);border:1px solid var(--b);border-radius:14px;padding:17px;box-shadow:var(--s)}.stat span,.pay span{font-size:11px;color:var(--m)}.stat strong,.pay strong{display:block;font-size:21px;margin-top:8px}.stat.net strong,.netv{color:var(--g)}.refund{color:#b71820}.card{background:var(--c);border:1px solid var(--b);border-radius:14px;box-shadow:var(--s);overflow:hidden}.card+.card{margin-top:16px}.card-head{padding:16px 18px;border-bottom:1px solid var(--b);display:flex;justify-content:space-between}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;white-space:nowrap}th,td{text-align:start;padding:13px 15px;border-bottom:1px solid var(--b);font-size:12px}th{background:var(--bg);color:var(--m);font-size:10px}.items-cell{white-space:normal;min-width:260px;line-height:1.7}.source{display:inline-block;padding:5px 8px;border-radius:20px;font-size:10px}.store{background:#eaf1ff;color:#2455a6}.pos{background:#fff0f1;color:#b71820}.money{font-weight:700}.empty{text-align:center;padding:45px;color:var(--m)}.alert{padding:12px 15px;border:1px solid #f2b8ba;background:#fff0f1;color:#a71920;border-radius:10px;margin-bottom:14px}
@media(max-width:1000px){.stats,.payments{grid-template-columns:1fr 1fr}.filters{grid-template-columns:1fr 1fr}}@media(max-width:800px){.app{grid-template-columns:1fr}.side{display:none}.head{flex-direction:column}}@media(max-width:520px){.stats,.payments,.filters{grid-template-columns:1fr}.content{padding:15px 12px 45px}.actions{width:100%}.actions .btn{flex:1}}@media print{.side,.top,.filters,.actions{display:none!important}.app{display:block}.content{padding:0}}
</style>
</head>
<body>
<div class="app">
<aside class="side"><a class="logo" href="{{ route('admin.dashboard') }}"><img src="{{ asset('images/logo.jpeg') }}" alt="لمسة أنوثة"></a><nav class="nav">
<a href="{{ route('admin.dashboard') }}">⌂ لوحة التحكم</a>
<a href="{{ route('admin.reports.index') }}">▥ المبيعات</a>
<a class="active" href="{{ route('admin.sales.summary') }}">◉ ملخص الحساب</a>
<a href="{{ route('admin.pos.index') }}">▰ نقطة البيع POS</a>
<a href="{{ route('admin.pos.shifts.index') }}">◷ ورديات الكاشير</a>
<a href="{{ route('admin.finance.index') }}">◎ الحسابات والمالية</a>
</nav></aside>
<main class="main"><header class="top"><h1>ملخص الحساب</h1><button class="tool" id="theme" type="button">☾</button></header>
<div class="content">
@if($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
<section class="head"><div><h2>كل المبيعات في مكان واحد</h2><p>المتجر الإلكتروني + POS + وسائل الدفع + المرتجعات.</p><p><strong>الفترة:</strong> {{ $from ?: 'بداية السجلات' }} إلى {{ $to ?: 'اليوم' }}</p></div><div class="actions"><button class="btn" onclick="window.print()" type="button">طباعة</button><a class="btn" href="{{ route('admin.sales.summary') }}">إعادة ضبط</a></div></section>
<form class="filters" method="GET" action="{{ route('admin.sales.summary') }}">
<input type="date" name="from" value="{{ $from }}" title="من تاريخ"><input type="date" name="to" value="{{ $to }}" title="إلى تاريخ"><button class="btn red" type="submit">تطبيق الفترة</button><a class="btn" href="{{ route('admin.sales.summary') }}">كل الفترات</a>
</form>
<section class="stats">
<div class="stat"><span>مبيعات المتجر</span><strong>{{ number_format((float)$summary['online_sales'],3) }} ر.ع</strong></div>
<div class="stat"><span>مبيعات POS قبل المرتجعات</span><strong>{{ number_format((float)$summary['pos_gross'],3) }} ر.ع</strong></div>
<div class="stat"><span>المرتجعات</span><strong class="refund">{{ number_format((float)$summary['refunds'],3) }} ر.ع</strong></div>
<div class="stat net"><span>صافي المبيعات</span><strong>{{ number_format((float)$summary['net_sales'],3) }} ر.ع</strong></div>
</section>
<section class="payments">
<div class="pay"><span>نقدي</span><strong>{{ number_format((float)$summary['cash'],3) }} ر.ع</strong></div>
<div class="pay"><span>بطاقة</span><strong>{{ number_format((float)$summary['card'],3) }} ر.ع</strong></div>
<div class="pay"><span>تحويل</span><strong>{{ number_format((float)$summary['transfer'],3) }} ر.ع</strong></div>
<div class="pay"><span>وسائل أخرى</span><strong>{{ number_format((float)$summary['other'],3) }} ر.ع</strong></div>
</section>
<section class="payments">
<div class="pay"><span>طلبات المتجر</span><strong>{{ $summary['online_orders_count'] }}</strong></div>
<div class="pay"><span>طلبات المتجر المدفوعة</span><strong>{{ $summary['online_paid_count'] }}</strong></div>
<div class="pay"><span>مبيعات POS</span><strong>{{ $summary['pos_sales_count'] }}</strong></div>
<div class="pay"><span>إجمالي العمليات</span><strong>{{ $summary['operations_count'] }}</strong></div>
</section>
<section class="card"><div class="card-head"><h3>الأصناف المباعة خلال الفترة</h3><span>{{ $productSummary->sum('quantity') }} قطعة</span></div><div class="table-wrap"><table>
<thead><tr><th>الصنف</th><th>SKU</th><th>الخيار</th><th>المتجر</th><th>POS</th><th>إجمالي الكمية</th><th>إجمالي المبيعات</th></tr></thead>
<tbody>@forelse($productSummary as $item)<tr>
<td><strong>{{ $item['name'] }}</strong></td><td>{{ $item['sku'] ?: '—' }}</td><td>{{ $item['variant'] ?: '—' }}</td><td>{{ $item['online_quantity'] }}</td><td>{{ $item['pos_quantity'] }}</td><td><strong>{{ $item['quantity'] }}</strong></td><td class="money">{{ number_format((float)$item['total'],3) }} ر.ع</td>
</tr>@empty<tr><td colspan="7"><div class="empty">لا توجد أصناف مباعة في الفترة المحددة.</div></td></tr>@endforelse</tbody>
</table></div></section>
<section class="card"><div class="card-head"><h3>سجل المبيعات الموحد</h3><span>{{ $activity->count() }} عملية</span></div><div class="table-wrap"><table>
<thead><tr><th>المصدر</th><th>رقم العملية</th><th>التاريخ</th><th>الأصناف المباعة</th><th>طريقة الدفع</th><th>حالة الدفع</th><th>الإجمالي</th><th>المرتجع</th><th>الصافي</th></tr></thead>
<tbody>@forelse($activity as $row)<tr>
<td><span class="source {{ $row['source'] }}">{{ $row['source']==='pos'?'POS':'المتجر' }}</span></td><td><strong>{{ $row['number'] }}</strong></td><td>{{ $row['date']?->timezone('Asia/Muscat')->format('Y-m-d H:i') }}</td><td class="items-cell">{{ $row['items'] ?: '—' }}</td><td>{{ $row['payment_method'] }}</td><td>{{ $row['payment_status'] }}</td><td class="money">{{ number_format((float)$row['amount'],3) }} ر.ع</td><td class="refund">{{ number_format((float)$row['refund'],3) }} ر.ع</td><td class="netv money">{{ number_format((float)$row['net'],3) }} ر.ع</td>
</tr>@empty<tr><td colspan="9"><div class="empty">لا توجد مبيعات في الفترة المحددة.</div></td></tr>@endforelse</tbody>
</table></div></section>
</div></main></div>
<script>const b=document.getElementById('theme');let t=localStorage.adminTheme||'light';function a(){document.body.classList.toggle('dark',t==='dark');b.textContent=t==='dark'?'☀':'☾'}b.onclick=()=>{t=t==='dark'?'light':'dark';localStorage.adminTheme=t;a()};a();</script>
</body></html>
