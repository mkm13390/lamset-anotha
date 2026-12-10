@php
    $bt = config('bank_transfer');
    $btOrder = $btOrder ?? null;
@endphp
<div class="bank-transfer-box" style="border:1px solid #e5d7c8;background:#fffaf4;border-radius:16px;padding:16px 18px;text-align:right;line-height:1.9">
    <strong style="display:block;margin-bottom:6px">بيانات التحويل البنكي</strong>
    <div>البنك: <strong>{{ $bt['bank_name'] }}</strong></div>
    <div>اسم الحساب: <strong dir="ltr">{{ $bt['account_name'] }}</strong></div>
    <div>رقم الحساب: <strong dir="ltr">{{ $bt['account_number'] }}</strong></div>
    @if(!empty($bt['iban']))<div>الآيبان: <strong dir="ltr">{{ $bt['iban'] }}</strong></div>@endif
    @if($btOrder)
        <div>رقم الطلب في وصف التحويل: <strong>#{{ $btOrder->order_number }}</strong></div>
        <div>المبلغ المطلوب: <strong>{{ number_format((float) $btOrder->total, 3) }} OMR</strong></div>
    @endif
    @if(!empty($bt['note']))<p style="margin:8px 0 0;font-size:.92em;opacity:.85">{{ $bt['note'] }}</p>@endif
</div>
