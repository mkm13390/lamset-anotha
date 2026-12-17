@extends('admin.sales-edit.layout')
@section('title', 'تعديل الطلب '.$order->order_number)
@section('content')
<div class="warn">
    تغيير <strong>حالة الطلب</strong> (مثل الإلغاء) يتم من صفحة الطلبات لأنه يعيد المخزون تلقائياً.
    تعديل المبالغ هنا لا يغيّر بنود الطلب ولا المخزون. كل تعديل يُسجَّل في سجل النشاط.
</div>
<form class="card" method="POST" action="{{ route('admin.sales-edit.orders.update', $order) }}">
    @csrf @method('PUT')
    <h2>بيانات العميل</h2>
    <div class="grid">
        <div><label>الاسم الأول</label><input name="first_name" value="{{ old('first_name', $order->first_name) }}" required></div>
        <div><label>اسم العائلة</label><input name="last_name" value="{{ old('last_name', $order->last_name) }}"></div>
        <div><label>الهاتف</label><input name="phone" value="{{ old('phone', $order->phone) }}"></div>
        <div><label>البريد</label><input name="email" type="email" value="{{ old('email', $order->email) }}"></div>
        <div><label>المحافظة</label><input name="governorate" value="{{ old('governorate', $order->governorate) }}"></div>
        <div><label>الولاية</label><input name="wilayat" value="{{ old('wilayat', $order->wilayat) }}"></div>
    </div>
    <div style="margin-top:12px"><label>العنوان</label><textarea name="address">{{ old('address', $order->address) }}</textarea></div>
    <div style="margin-top:12px"><label>ملاحظات</label><textarea name="notes">{{ old('notes', $order->notes) }}</textarea></div>

    <h2 style="margin-top:18px">المبالغ والدفع</h2>
    <div class="grid">
        <div><label>المجموع الفرعي</label><input name="subtotal" type="number" step="0.001" min="0" value="{{ old('subtotal', $order->subtotal) }}" required></div>
        <div><label>رسوم الشحن</label><input name="shipping_fee" type="number" step="0.001" min="0" value="{{ old('shipping_fee', $order->shipping_fee ?? 0) }}" required></div>
        <div><label>الخصم</label><input name="discount_amount" type="number" step="0.001" min="0" value="{{ old('discount_amount', $order->discount_amount ?? 0) }}" required></div>
        <div><label>الإجمالي</label><input name="total" type="number" step="0.001" min="0" value="{{ old('total', $order->total) }}" required></div>
        <div><label>حالة الدفع</label>
            <select name="payment_status">
                @foreach ($paymentStatuses as $ps)
                    <option value="{{ $ps }}" @selected(old('payment_status', $order->payment_status) === $ps)>{{ $ps }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <h2 style="margin-top:18px">التواريخ</h2>
    <div class="grid">
        <div><label>تاريخ ووقت الطلب</label><input name="created_at" type="datetime-local" step="1" value="{{ old('created_at', $order->created_at?->format('Y-m-d\TH:i:s')) }}" required></div>
        <div><label>تاريخ ووقت الدفع</label><input name="paid_at" type="datetime-local" step="1" value="{{ old('paid_at', $order->paid_at?->format('Y-m-d\TH:i:s')) }}"></div>
    </div>
    <p class="muted" style="margin-top:6px">التوقيت بتوقيت عُمان.</p>

    <div style="margin-top:16px"><button class="btn">حفظ التعديلات</button></div>
</form>
@endsection
