@extends('admin.sales-edit.layout')
@section('title', 'تعديل المبيعات')
@section('content')
<form class="card" method="GET" action="{{ route('admin.sales-edit.index') }}">
    <div class="grid">
        <div><label>بحث (رقم الطلب / الفاتورة / الاسم / الهاتف)</label><input name="q" value="{{ $q }}"></div>
        <div style="align-self:end"><button class="btn">بحث</button></div>
    </div>
</form>

<div class="card">
    <h2>طلبات المتجر</h2>
    <table>
        <tr><th>الرقم</th><th>العميل</th><th>الإجمالي</th><th>الحالة</th><th>التاريخ</th><th></th></tr>
        @forelse ($orders as $o)
            <tr>
                <td>{{ $o->order_number }}</td>
                <td>{{ trim($o->first_name.' '.$o->last_name) }}</td>
                <td>{{ number_format((float) $o->total, 3) }}</td>
                <td>{{ $o->status }}</td>
                <td>{{ $o->created_at?->format('Y-m-d H:i') }}</td>
                <td><a class="btn ghost" href="{{ route('admin.sales-edit.orders.edit', $o) }}">تعديل</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">لا توجد نتائج.</td></tr>
        @endforelse
    </table>
</div>

<div class="card">
    <h2>مبيعات نقطة البيع</h2>
    <table>
        <tr><th>رقم البيع</th><th>العميل</th><th>الإجمالي</th><th>الحالة</th><th>التاريخ</th><th></th></tr>
        @forelse ($sales as $s)
            <tr>
                <td>{{ $s->sale_number }}</td>
                <td>{{ $s->customer_name ?: '—' }}</td>
                <td>{{ number_format((float) $s->total, 3) }}</td>
                <td>{{ $s->status }}</td>
                <td>{{ $s->created_at?->format('Y-m-d H:i') }}</td>
                <td><a class="btn ghost" href="{{ route('admin.sales-edit.pos.edit', $s) }}">تعديل</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">لا توجد نتائج.</td></tr>
        @endforelse
    </table>
</div>
@endsection
