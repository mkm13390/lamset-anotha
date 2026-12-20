<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>المبيعات | لمسة أنوثة</title>
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        :root{--red:#e21b23;--bg:#f4f5f7;--card:#fff;--text:#171717;--muted:#6b6f76;--border:#e2e4e7;--green:#0a7d46;--shadow:0 8px 28px rgba(0,0,0,.07)}
        body{font-family:Arial,"Segoe UI",Tahoma,sans-serif;background:var(--bg);color:var(--text);font-size:16px;line-height:1.6}
        a{color:inherit;text-decoration:none}
        .wrap{width:min(1180px,95%);margin:26px auto 60px}
        .top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px}
        .top h1{font-size:28px}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:40px;padding:0 14px;border-radius:9px;border:1px solid var(--border);background:var(--card);color:var(--text);font-size:14px;cursor:pointer;white-space:nowrap}
        .btn:hover{border-color:#bbb}
        .btn.red{background:var(--red);border-color:var(--red);color:#fff}
        .btn.wa{background:#25d366;border-color:#25d366;color:#fff}
        .btn.sm{min-height:36px;padding:0 11px}
        .search{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px}
        .search input{flex:1;min-width:220px;min-height:44px;padding:0 14px;border:1px solid var(--border);border-radius:10px;font-size:15px;background:var(--card);color:var(--text)}
        .box{background:var(--card);border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow);margin-bottom:26px;overflow:hidden}
        .box-head{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding:16px 20px;border-bottom:1px solid var(--border)}
        .box-head h2{font-size:20px}
        .count{color:var(--muted);font-size:14px}
        .scroll{overflow:auto}
        table{width:100%;border-collapse:collapse;min-width:760px}
        th,td{padding:13px 14px;text-align:start;border-bottom:1px solid var(--border);font-size:15px;vertical-align:middle}
        th{background:var(--bg);color:var(--muted);font-weight:normal;font-size:14px}
        tr:last-child td{border-bottom:0}
        .acts{display:flex;gap:7px;flex-wrap:wrap}
        .tag{display:inline-block;padding:3px 10px;border-radius:20px;background:var(--bg);font-size:13px}
        .tag.ok{background:#e4f6ec;color:var(--green)}
        .tag.bad{background:#fde8e9;color:var(--red)}
        .empty{padding:28px;text-align:center;color:var(--muted)}
        .note{color:var(--muted);font-size:13px;padding:12px 20px;border-top:1px solid var(--border)}
        .pager{display:flex;gap:6px;flex-wrap:wrap;padding:14px 20px;border-top:1px solid var(--border)}
        .pager a,.pager span{min-width:38px;height:38px;display:inline-grid;place-items:center;padding:0 10px;border:1px solid var(--border);border-radius:8px;font-size:14px;background:var(--card)}
        .pager .on{background:var(--red);border-color:var(--red);color:#fff}
        .pager .off{color:#aaa}
        .num{direction:ltr;unicode-bidi:plaintext}
        .st-row td:first-child{border-inline-start:6px solid #b8bcc4}
        .st-o-pending{background:#fff8e8}
        .st-o-pending td:first-child{border-inline-start-color:#f59e0b}
        .st-o-processing{background:#eef4ff}
        .st-o-processing td:first-child{border-inline-start-color:#2563eb}
        .st-o-shipped{background:#f4efff}
        .st-o-shipped td:first-child{border-inline-start-color:#7c3aed}
        .st-o-delivered{background:#eaf8f0}
        .st-o-delivered td:first-child{border-inline-start-color:#0a7d46}
        .st-o-cancelled{background:#fdeeee}
        .st-o-cancelled td:first-child{border-inline-start-color:#e21b23}
        .st-p-completed{background:#eaf8f0}
        .st-p-completed td:first-child{border-inline-start-color:#0a7d46}
        .st-p-returned{background:#fff1e8}
        .st-p-returned td:first-child{border-inline-start-color:#ea580c}
        .st-p-partially_returned{background:#fff1e8}
        .st-p-partially_returned td:first-child{border-inline-start-color:#ea580c}
        .st-p-cancelled{background:#fdeeee}
        .st-p-cancelled td:first-child{border-inline-start-color:#e21b23}
        .st-p-voided{background:#fdeeee}
        .st-p-voided td:first-child{border-inline-start-color:#e21b23}
        .legend{display:flex;gap:14px;flex-wrap:wrap;margin:0 0 18px;font-size:14px;color:var(--muted)}
        .legend i{display:inline-block;width:14px;height:14px;border-radius:4px;vertical-align:-2px;margin-inline-end:6px}
        @media(max-width:700px){.st-row{border-inline-start:6px solid #b8bcc4}.st-row td:first-child{border-inline-start:0}}
        @media(max-width:700px){.st-o-pending{border-inline-start-color:#f59e0b}}
        @media(max-width:700px){.st-o-processing{border-inline-start-color:#2563eb}}
        @media(max-width:700px){.st-o-shipped{border-inline-start-color:#7c3aed}}
        @media(max-width:700px){.st-o-delivered{border-inline-start-color:#0a7d46}}
        @media(max-width:700px){.st-o-cancelled{border-inline-start-color:#e21b23}}
        @media(max-width:700px){.st-p-completed{border-inline-start-color:#0a7d46}}
        @media(max-width:700px){.st-p-returned{border-inline-start-color:#ea580c}}
        @media(max-width:700px){.st-p-partially_returned{border-inline-start-color:#ea580c}}
        @media(max-width:700px){.st-p-cancelled{border-inline-start-color:#e21b23}}
        @media(max-width:700px){.st-p-voided{border-inline-start-color:#e21b23}}
        @media(max-width:700px){
            table{min-width:0}
            thead{display:none}
            tbody tr{display:block;padding:12px 16px;border-bottom:1px solid var(--border)}
            tbody tr:last-child{border-bottom:0}
            td{display:flex;justify-content:space-between;align-items:center;gap:12px;border:0;padding:6px 0}
            td[data-l]::before{content:attr(data-l);color:var(--muted);font-size:13px;flex:none}
            td.empty{display:block}
            .acts{justify-content:flex-end}
        }
    </style>
</head>
<body>
@php
    $orderStatus = ['pending' => 'قيد الانتظار', 'processing' => 'قيد التجهيز', 'shipped' => 'تم الشحن', 'delivered' => 'تم التسليم', 'cancelled' => 'ملغي'];
    $payStatus = ['pending' => 'قيد الانتظار', 'paid' => 'مدفوع', 'failed' => 'فشل الدفع', 'refunded' => 'مسترجع'];
    $posStatus = ['completed' => 'مكتمل', 'returned' => 'مرتجع', 'partially_returned' => 'مرتجع جزئيًا', 'cancelled' => 'ملغي', 'voided' => 'ملغي'];
@endphp

<div class="wrap">

    <div class="top">
        <h1>المبيعات</h1>
        <div class="acts">
            <a class="btn" href="{{ route('admin.dashboard') }}">← لوحة التحكم</a>
            <a class="btn red" href="{{ route('admin.pos.index') }}">نقطة البيع</a>
        </div>
    </div>

    <form class="search" method="get" action="{{ route('admin.sales.index') }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="ابحثي برقم الطلب أو الإيصال أو اسم العميل أو هاتفه">
        <button class="btn red" type="submit">بحث</button>
        @if($q !== '')
            <a class="btn" href="{{ route('admin.sales.index') }}">مسح البحث</a>
        @endif
    </form>

    <div class="legend">
        <span><i style="background:#f59e0b"></i>قيد الانتظار</span>
        <span><i style="background:#2563eb"></i>قيد التجهيز</span>
        <span><i style="background:#7c3aed"></i>تم الشحن</span>
        <span><i style="background:#0a7d46"></i>تم التسليم / مكتمل</span>
        <span><i style="background:#ea580c"></i>مرتجع</span>
        <span><i style="background:#e21b23"></i>ملغي</span>
    </div>

    {{-- ══ الطلبات عبر الموقع ══ --}}
    <section class="box" id="orders">
        <div class="box-head">
            <h2>الطلبات عبر الموقع</h2>
            <span class="count">{{ $orders->total() }} طلب</span>
        </div>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>رقم الطلب</th>
                        <th>العميل</th>
                        <th>التاريخ</th>
                        <th>الإجمالي</th>
                        <th>الحالة</th>
                        <th>الفاتورة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr class="{{ 'st-row st-o-' . ($order->status ?: 'none') }}">
                            <td data-l="رقم الطلب" class="num"><strong>{{ $order->hub_number }}</strong></td>
                            <td data-l="العميل">{{ $order->hub_name }}<br><small class="num" style="color:var(--muted)">{{ $order->phone }}</small></td>
                            <td data-l="التاريخ" class="num">{{ optional($order->created_at)->format('Y-m-d H:i') }}</td>
                            <td data-l="الإجمالي" class="num"><strong>{{ number_format((float) $order->total, 3) }}</strong> <x-omr-symbol /></td>
                            <td data-l="الحالة">
                                <span class="tag {{ $order->status === 'delivered' ? 'ok' : ($order->status === 'cancelled' ? 'bad' : '') }}">{{ $orderStatus[$order->status] ?? $order->status }}</span>
                                <span class="tag {{ $order->payment_status === 'paid' ? 'ok' : ($order->payment_status === 'failed' ? 'bad' : '') }}">{{ $payStatus[$order->payment_status] ?? ($order->payment_status ?: '—') }}</span>
                            </td>
                            <td data-l="الفاتورة">
                                <div class="acts">
                                    <a class="btn sm" href="{{ $order->hub_view }}" target="_blank" rel="noopener">عرض</a>
                                    <a class="btn sm" href="{{ $order->hub_download }}" target="_blank" rel="noopener">تحميل</a>
                                    <a class="btn sm wa" href="{{ $order->hub_wa }}" target="_blank" rel="noopener">واتساب</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">{{ $q !== '' ? 'لا توجد طلبات مطابقة للبحث.' : 'لا توجد طلبات بعد.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.sales._pager', ['p' => $orders])
    </section>

    {{-- ══ مبيعات نقطة البيع ══ --}}
    <section class="box" id="pos">
        <div class="box-head">
            <h2>مبيعات نقطة البيع</h2>
            <span class="count">{{ $pos->total() }} عملية</span>
        </div>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>رقم الإيصال</th>
                        <th>العميل</th>
                        <th>التاريخ</th>
                        <th>الإجمالي</th>
                        <th>الحالة</th>
                        <th>الإيصال</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pos as $sale)
                        <tr class="{{ 'st-row st-p-' . ($sale->status ?: 'none') }}">
                            <td data-l="رقم الإيصال" class="num"><strong>{{ $sale->hub_number }}</strong></td>
                            <td data-l="العميل">{{ $sale->hub_name }}<br><small class="num" style="color:var(--muted)">{{ $sale->customer_phone }}</small></td>
                            <td data-l="التاريخ" class="num">{{ optional($sale->completed_at ?: $sale->created_at)->format('Y-m-d H:i') }}</td>
                            <td data-l="الإجمالي" class="num"><strong>{{ number_format((float) $sale->total, 3) }}</strong> <x-omr-symbol /></td>
                            <td data-l="الحالة"><span class="tag {{ $sale->status === 'completed' ? 'ok' : (in_array($sale->status, ['cancelled', 'voided'], true) ? 'bad' : '') }}">{{ $posStatus[$sale->status] ?? ($sale->status ?: '—') }}</span></td>
                            <td data-l="الإيصال">
                                <div class="acts">
                                    <a class="btn sm" href="{{ $sale->hub_view }}" target="_blank" rel="noopener">عرض</a>
                                    <a class="btn sm" href="{{ $sale->hub_download }}" target="_blank" rel="noopener">تحميل</a>
                                    <a class="btn sm wa" href="{{ $sale->hub_wa }}" target="_blank" rel="noopener">واتساب</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">{{ $q !== '' ? 'لا توجد مبيعات مطابقة للبحث.' : 'لا توجد مبيعات نقطة بيع بعد.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.sales._pager', ['p' => $pos])
        <div class="note">«تحميل» يفتح الفاتورة ونافذة الطباعة، اختاري «حفظ كـ PDF» لتحفظيها. «واتساب» يفتح محادثة مع العميل وفيها رابط الفاتورة صالح لمدة {{ $shareDays }} يومًا. إن لم يكن للعميل رقم هاتف محفوظ تختارين جهة الاتصال بنفسك.</div>
    </section>

</div>

@include('partials.omr-assets')
</body>
</html>
