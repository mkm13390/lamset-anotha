<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>إيصال {{ $receipt_number }}</title>
    <style>
        *{box-sizing:border-box}
        body{
            margin:0;
            background:#f3f3f3;
            font-family:Tahoma,Arial,sans-serif;
            color:#111;
        }
        .receipt{
            width:80mm;
            max-width:100%;
            margin:18px auto;
            background:#fff;
            padding:8mm 5mm;
        }
        .center{text-align:center}
        .receipt-logo{
            display:block;
            width:46mm;
            max-width:70%;
            height:auto;
            margin:0 auto 6px;
            -webkit-print-color-adjust:exact;
            print-color-adjust:exact;
        }
        h1{font-size:21px;margin:0 0 5px}
        .muted{font-size:13px;color:#444;line-height:1.7}
        .line{border-top:1px dashed #222;margin:9px 0}
        .meta{font-size:14px;line-height:1.85}
        table{width:100%;border-collapse:collapse;font-size:13px}
        th,td{padding:4px 1px;text-align:right;vertical-align:top}
        th{border-bottom:1px solid #222}
        .num{text-align:left;white-space:nowrap}
        .totals{font-size:14px;line-height:1.9}
        .totals div{display:flex;justify-content:space-between;gap:8px}
        .grand{font-size:19px;font-weight:800}
        .payments{font-size:13px;line-height:1.7}
        .actions{
            width:80mm;
            max-width:100%;
            margin:0 auto 20px;
            display:flex;
            gap:8px;
        }
        .actions button{
            flex:1;
            padding:10px;
            border:0;
            border-radius:8px;
            cursor:pointer;
        }
        @media print{
            body{background:#fff}
            body{color:#000}
            .receipt{margin:0;padding:4mm;width:80mm}
            .muted{color:#000}
            tr{break-inside:avoid}
            .actions{display:none}
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="center">
            <img class="receipt-logo" src="{{ asset('images/logo.jpeg') }}" alt="لمسة أنوثة">
            <h1>لمسة أنوثة</h1>
            <div class="muted">السجل التجاري: <strong>{{ config('storefront.legal.commercial_registration') ?: '1407619' }}</strong></div>
            @if(config('tax.enabled') && config('tax.number'))
                <div class="muted">الرقم الضريبي: <strong>{{ config('tax.number') }}</strong></div>
            @endif
            @if(config('storefront.legal.license_number'))
                <div class="muted">رقم الترخيص: <strong>{{ config('storefront.legal.license_number') }}</strong></div>
            @endif
            <div class="muted">إيصال نقطة البيع</div>
            <strong>{{ $receipt_number }}</strong>
        </div>

        <div class="line"></div>

        <div class="meta">
            <div>رقم العملية: {{ $sale_number }}</div>
            <div>التاريخ: {{ optional($completed_at)->format('Y-m-d H:i') }}</div>
            <div>الكاشير: {{ $cashier ?: '-' }}</div>
            <div>الخزينة: {{ $register ?: '-' }}</div>
            <div>العميل: {{ $customer_name }}</div>
            @if($customer_phone)
                <div>الهاتف: {{ $customer_phone }}</div>
            @endif
        </div>

        <div class="line"></div>

        <table>
            <thead>
                <tr>
                    <th>الصنف</th>
                    <th>ك</th>
                    <th class="num">المبلغ</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>
                            {{ $item->product_name_ar ?: 'منتج' }}
                            @if($item->sku)
                                <div class="muted">{{ $item->sku }}</div>
                            @endif
                            @if((float)$item->line_discount > 0)
                                <div class="muted">
                                    خصم صنف:
                                    {{ number_format((float)$item->line_discount,3) }}
                                </div>
                            @endif
                        </td>
                        <td>{{ $item->quantity }}</td>
                        <td class="num">
                            {{ number_format((float)$item->line_total,3) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="line"></div>

        <div class="totals">
            <div>
                <span>المجموع الفرعي</span>
                <strong>{{ number_format($subtotal,3) }}</strong>
            </div>
            <div>
                <span>خصم الفاتورة</span>
                <strong>{{ number_format($discount_amount,3) }}</strong>
            </div>
            @if(config('tax.enabled'))
                @php
                    $taxRate = (float) config('tax.rate', 5);
                    $netTotal = round((float) $total / (1 + $taxRate / 100), 3);
                    $taxAmount = round((float) $total - $netTotal, 3);
                @endphp
                <div>
                    <span>الإجمالي قبل الضريبة</span>
                    <strong>{{ number_format($netTotal,3) }}</strong>
                </div>
                <div>
                    <span>{{ config('tax.label') }} {{ rtrim(rtrim(number_format($taxRate,2),'0'),'.') }}%</span>
                    <strong>{{ number_format($taxAmount,3) }}</strong>
                </div>
            @endif
            <div class="grand">
                <span>الإجمالي</span>
                <span>{{ number_format($total,3) }} <x-omr-symbol /></span>
            </div>
            @if($cash_received > 0)
                <div>
                    <span>المستلم نقدًا</span>
                    <strong>{{ number_format($cash_received,3) }}</strong>
                </div>
                <div>
                    <span>الباقي</span>
                    <strong>{{ number_format($change_due,3) }}</strong>
                </div>
            @endif
        </div>

        <div class="line"></div>

        <div class="payments">
            <strong>الدفعات</strong>
            @foreach($payments as $payment)
                <div>
                    {{ $payment->payment_method }}
                    :
                    {{ number_format((float)$payment->amount,3) }} <x-omr-symbol />
                    @if($payment->reference)
                        | {{ $payment->reference }}
                    @endif
                </div>
            @endforeach
        </div>

        <div class="line"></div>

        <div class="center muted">
            شكرًا لتسوقكم معنا
        </div>
    </div>

    <div class="actions">
        <button onclick="window.print()">طباعة</button>
        <button onclick="window.close()">إغلاق</button>
    </div>
@include('partials.omr-assets')
<script>
if (new URLSearchParams(location.search).get('print') === '1') {
    window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 500); });
}
</script>
</body>
</html>
