<!-- payment-mark-v3 -->
@php
$paymentLogos = [
    'visa' => 'visa.png',
    'mastercard' => 'mastercard.png',
    'apple' => 'apple_pay.png',
    'omannet' => 'omannet.png',
    'maal' => 'maal.png',
    'thawani' => 'thawani-pay-official.png',
];

$isThawani = ($mark === 'thawani');
@endphp

@if(isset($paymentLogos[$mark]))
<img
    src="{{ asset('images/payments/'.$paymentLogos[$mark]) }}?v=3"
    alt="{{ $label }}"
    width="{{ $isThawani ? 180 : 45 }}" height="{{ $isThawani ? 46 : 22 }}"
    loading="lazy" decoding="async"
    style="{{ $isThawani ? 'width:180px;height:46px;' : 'width:45px;height:22px;' }}object-fit:contain;"
>
@else
<span>{{ $label }}</span>
@endif
