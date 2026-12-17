@extends('admin.sales-edit.layout')
@section('title', 'تعديل البيع '.$sale->sale_number)
@section('content')
<div class="warn">
    تعديل المبالغ هنا لا يغيّر الدفعات ولا حركة الصندوق ولا البنود. تغيير التاريخ يؤثر على تقارير اليوم والورديات.
    حالة البيع (إلغاء/مرتجع) تتم من شاشة نقطة البيع. كل تعديل يُسجَّل في سجل النشاط.
</div>
<form class="card" method="POST" action="{{ route('admin.sales-edit.pos.update', $sale) }}">
    @csrf @method('PUT')
    <h2>البيانات</h2>
    <div class="grid">
        <div><label>اسم العميل</label><input name="customer_name" value="{{ old('customer_name', $sale->customer_name) }}"></div>
        <div><label>هاتف العميل</label><input name="customer_phone" value="{{ old('customer_phone', $sale->customer_phone) }}"></div>
    </div>
    <div style="margin-top:12px"><label>ملاحظات</label><textarea name="notes">{{ old('notes', $sale->notes) }}</textarea></div>

    <h2 style="margin-top:18px">المبالغ</h2>
    <div class="grid">
        <div><label>المجموع الفرعي</label><input name="subtotal" type="number" step="0.001" min="0" value="{{ old('subtotal', $sale->subtotal) }}" required></div>
        <div><label>الخصم</label><input name="discount_amount" type="number" step="0.001" min="0" value="{{ old('discount_amount', $sale->discount_amount) }}" required></div>
        <div><label>الإجمالي</label><input name="total" type="number" step="0.001" min="0" value="{{ old('total', $sale->total) }}" required></div>
        <div><label>المبلغ المستلم</label><input name="cash_received" type="number" step="0.001" min="0" value="{{ old('cash_received', $sale->cash_received) }}" required></div>
        <div><label>الباقي</label><input name="change_due" type="number" step="0.001" min="0" value="{{ old('change_due', $sale->change_due) }}" required></div>
    </div>

    <h2 style="margin-top:18px">التواريخ</h2>
    <div class="grid">
        <div><label>تاريخ ووقت البيع</label><input name="created_at" type="datetime-local" step="1" value="{{ old('created_at', $sale->created_at?->format('Y-m-d\TH:i:s')) }}" required></div>
        <div><label>تاريخ ووقت الإكمال</label><input name="completed_at" type="datetime-local" step="1" value="{{ old('completed_at', $sale->completed_at?->format('Y-m-d\TH:i:s')) }}"></div>
    </div>
    <p class="muted" style="margin-top:6px">التوقيت بتوقيت عُمان.</p>

    <label class="check" style="margin-top:14px;font-size:13px;color:var(--text)">
        <input type="checkbox" name="sync_related" value="1" checked>
        <span>تحريك تواريخ السجلات المرتبطة (الدفعات والبنود وحركة الصندوق) بنفس فارق تاريخ البيع</span>
    </label>

    <div style="margin-top:16px"><button class="btn">حفظ التعديلات</button></div>
</form>
@endsection
