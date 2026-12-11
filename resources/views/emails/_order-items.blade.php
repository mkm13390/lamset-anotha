@foreach($order->items as $item)
    <p style="margin:4px 0">
        {{ $item->product_name_ar }}
        @if($item->color_name_ar) — {{ $item->color_name_ar }} @endif
        @if($item->size) — {{ $item->size }} @endif
        <br>الكمية: {{ $item->quantity }} × {{ number_format((float) $item->unit_price, 3) }} ر.ع
        = {{ number_format((float) $item->line_total, 3) }} ر.ع
    </p>
@endforeach
<hr style="border:0;border-top:1px solid #eee;margin:14px 0">
<p style="margin:4px 0">المجموع: {{ number_format((float) $order->subtotal, 3) }} ر.ع</p>
@if((float) $order->discount_amount > 0)
    <p style="margin:4px 0">الخصم: -{{ number_format((float) $order->discount_amount, 3) }} ر.ع</p>
@endif
<p style="margin:4px 0">الشحن: {{ number_format((float) $order->shipping_fee, 3) }} ر.ع</p>
<p style="margin:4px 0"><strong>الإجمالي: {{ number_format((float) $order->total, 3) }} ر.ع</strong></p>
