@extends('admin.layouts.reservations')

@section('content')
<div dir="rtl" class="reservation-admin">
    <style>
        .reservation-admin{padding:20px;color:#e5e7eb}.reservation-admin *{box-sizing:border-box}
        .ra-title{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px}
        .ra-title h1{margin:0;font-size:28px}.ra-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:18px}
        .ra-stat,.ra-card{background:#111827;border:1px solid #293244;border-radius:15px;padding:16px}.ra-stat strong{display:block;font-size:25px;margin-top:6px}
        .ra-filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px}.ra-filters input,.ra-filters select,.ra-card input,.ra-card select,.ra-card textarea{background:#0b1220;color:#f9fafb;border:1px solid #374151;border-radius:9px;padding:10px;max-width:100%}
        .ra-filters input{flex:1;min-width:180px}.ra-btn{border:0;border-radius:9px;padding:10px 14px;font-weight:700;cursor:pointer;background:#2563eb;color:white}.ra-btn:disabled{opacity:.5;cursor:not-allowed}
        .ra-card{margin-bottom:14px}.ra-head{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:flex-start}.ra-card h2{font-size:19px;margin:0 0 8px}.ra-meta{display:flex;gap:12px;flex-wrap:wrap;color:#cbd5e1;font-size:14px;margin:10px 0}
        .ra-pill{display:inline-block;border-radius:999px;padding:6px 10px;font-size:12px;font-weight:700}.ra-pending{background:#422006;color:#fbbf24}.ra-approved{background:#064e3b;color:#6ee7b7}.ra-cancelled{background:#7f1d1d;color:#fecaca}.ra-unpaid{background:#422006;color:#fbbf24}.ra-partial{background:#1e3a8a;color:#bfdbfe}.ra-paid{background:#064e3b;color:#6ee7b7}
        .ra-items{width:100%;border-collapse:collapse;margin:12px 0}.ra-items th,.ra-items td{padding:9px;border-bottom:1px solid #293244;text-align:right;vertical-align:top}.ra-items th{color:#94a3b8;font-size:13px}
        .ra-actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:14px}.ra-panel{background:#0b1220;border:1px solid #293244;border-radius:12px;padding:12px}.ra-panel h3{font-size:15px;margin:0 0 10px}.ra-panel form{display:flex;gap:8px;flex-wrap:wrap;align-items:end}.ra-panel label{display:block;font-size:12px;color:#cbd5e1;margin-bottom:5px}.ra-field{flex:1;min-width:130px}.ra-field input,.ra-field select{width:100%}.ra-green{background:#047857}.ra-red{background:#b91c1c}.ra-muted{color:#94a3b8;font-size:13px}.ra-history{margin-top:12px;border-top:1px solid #293244;padding-top:10px}.ra-history details{margin-top:8px}.ra-history li{margin:7px 0;color:#cbd5e1;font-size:13px}.ra-alert{padding:11px 14px;border-radius:10px;margin-bottom:14px;background:#064e3b;color:#d1fae5}.ra-errors{background:#7f1d1d;color:#fee2e2;padding:12px;border-radius:10px;margin-bottom:14px}.ra-pagination{margin-top:20px}
        @media(max-width:760px){.ra-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.ra-actions{grid-template-columns:1fr}.reservation-admin{padding:12px}.ra-title h1{font-size:23px}.ra-items{font-size:13px}.ra-items th,.ra-items td{padding:7px}}
    </style>

    <div class="ra-title"><h1>إدارة حجوزات المنتجات</h1><span class="ra-muted">إجمالي النتائج: {{ $reservations->total() }}</span></div>

    @if(session('success'))<div class="ra-alert">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="ra-errors"><strong>تعذر تنفيذ العملية:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="ra-stats">
        <div class="ra-stat">إجمالي الحجوزات<strong>{{ $counts['all'] ?? 0 }}</strong></div>
        <div class="ra-stat">قيد الانتظار<strong>{{ $counts['pending_approval'] ?? 0 }}</strong></div>
        <div class="ra-stat">تمت الموافقة<strong>{{ $counts['approved'] ?? 0 }}</strong></div>
        <div class="ra-stat">ملغاة<strong>{{ $counts['cancelled'] ?? 0 }}</strong></div>
    </div>

    <form method="GET" action="{{ route('admin.product-reservations.index') }}" class="ra-filters">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث برقم الحجز أو اسم العميل أو الجوال">
        <select name="status"><option value="">كل حالات الحجز</option><option value="pending_approval" @selected(request('status')==='pending_approval')>قيد الانتظار</option><option value="approved" @selected(request('status')==='approved')>تمت الموافقة</option><option value="cancelled" @selected(request('status')==='cancelled')>ملغي</option></select>
        <select name="payment_status"><option value="">كل حالات الدفع</option><option value="unpaid" @selected(request('payment_status')==='unpaid')>غير مدفوع</option><option value="partial" @selected(request('payment_status')==='partial')>مدفوع جزئياً</option><option value="paid" @selected(request('payment_status')==='paid')>مدفوع بالكامل</option></select>
        <button class="ra-btn" type="submit">بحث وتصفية</button>
        <a class="ra-btn" style="background:#374151;text-decoration:none" href="{{ route('admin.product-reservations.index') }}">مسح</a>
    </form>

    @forelse($reservations as $reservation)
        @php
            $statusLabels = ['pending_approval' => 'قيد الانتظار', 'approved' => 'تمت الموافقة', 'cancelled' => 'ملغي'];
            $paymentLabels = ['unpaid' => 'غير مدفوع', 'partial' => 'مدفوع جزئياً', 'paid' => 'مدفوع بالكامل'];
            $paidTotal = (float) $reservation->payments->sum('amount');
        @endphp
        <section class="ra-card">
            <div class="ra-head">
                <div><h2>الحجز {{ $reservation->reservation_number }}</h2><div class="ra-meta"><span>تاريخ الطلب: {{ optional($reservation->created_at)->timezone('Asia/Muscat')->format('Y-m-d h:i A') }}</span><span>العميل: <strong>{{ $reservation->customer_name }}</strong></span><span>الجوال: <a style="color:#93c5fd" href="tel:{{ $reservation->customer_phone }}">{{ $reservation->customer_phone }}</a></span>@if($reservation->customer_email)<span>البريد: {{ $reservation->customer_email }}</span>@endif</div></div>
                <div><span class="ra-pill ra-{{ $reservation->status === 'approved' ? 'approved' : ($reservation->status === 'cancelled' ? 'cancelled' : 'pending') }}">{{ $statusLabels[$reservation->status] ?? $reservation->status }}</span> <span class="ra-pill ra-{{ $reservation->payment_status === 'paid' ? 'paid' : ($reservation->payment_status === 'partial' ? 'partial' : 'unpaid') }}">{{ $paymentLabels[$reservation->payment_status] ?? $reservation->payment_status }}</span></div>
            </div>

            <table class="ra-items"><thead><tr><th>المنتج</th><th>الخيارات</th><th>الكمية</th><th>سعر الوحدة</th><th>الإجمالي</th></tr></thead><tbody>
                @foreach($reservation->items as $item)
                    <tr><td>{{ $item->product_name_ar ?: ($item->product_name_en ?: 'منتج') }}<div class="ra-muted">{{ $item->sku }}</div></td><td>{{ $item->color_name_ar ?: $item->color_name_en }} {{ $item->size }}</td><td>{{ $item->quantity }}</td><td>{{ number_format((float)$item->unit_price, 3) }} ر.ع</td><td>{{ number_format((float)$item->line_total, 3) }} ر.ع</td></tr>
                @endforeach
            </tbody></table>

            <div class="ra-meta"><strong>قيمة الحجز: {{ number_format((float)$reservation->subtotal, 3) }} ر.ع</strong><span>العربون المطلوب: {{ number_format((float)$reservation->deposit_amount, 3) }} ر.ع</span><span>العربون المحصل: {{ number_format((float)$reservation->deposit_paid, 3) }} ر.ع</span><span>إجمالي المدفوع: {{ number_format($paidTotal, 3) }} ر.ع</span><strong>المتبقي: {{ number_format((float)$reservation->remaining_amount, 3) }} ر.ع</strong></div>

            <div class="ra-actions">
                <div class="ra-panel"><h3>تحديث حالة الحجز</h3>
                    <form method="POST" action="{{ route('admin.product-reservations.updateStatus', $reservation->id) }}">@csrf @method('PUT')
                        <div class="ra-field"><label>الحالة</label><select name="status" required><option value="pending_approval" @selected($reservation->status==='pending_approval')>قيد الانتظار</option><option value="approved" @selected($reservation->status==='approved')>موافقة</option><option value="cancelled" @selected($reservation->status==='cancelled')>إلغاء</option></select></div>
                        <button class="ra-btn" type="submit">حفظ الحالة</button>
                    </form>
                    @if($reservation->approved_at)<div class="ra-muted">اعتمد بتاريخ {{ \Carbon\Carbon::parse($reservation->approved_at)->timezone('Asia/Muscat')->format('Y-m-d h:i A') }}</div>@endif
                </div>

                <div class="ra-panel"><h3>تحديد العربون المطلوب</h3>
                    <form method="POST" action="{{ route('admin.product-reservations.updateDeposit', $reservation->id) }}">@csrf @method('PATCH')
                        <div class="ra-field"><label>العربون (ر.ع)</label><input type="number" name="deposit_amount" min="0" max="{{ $reservation->subtotal }}" step="0.001" value="{{ number_format((float)$reservation->deposit_amount, 3, '.', '') }}" required></div>
                        <button class="ra-btn" type="submit">حفظ العربون</button>
                    </form>
                </div>

                @if($reservation->status === 'approved' && (float)$reservation->remaining_amount > 0)
                <div class="ra-panel"><h3>تسجيل دفعة</h3>
                    <form method="POST" action="{{ route('admin.product-reservations.recordPayment', $reservation->id) }}">@csrf
                        <div class="ra-field"><label>نوع الدفعة</label><select name="payment_type" required><option value="deposit">عربون</option><option value="balance">سداد من الرصيد</option></select></div>
                        <div class="ra-field"><label>المبلغ (ر.ع)</label><input type="number" name="amount" min="0.001" max="{{ $reservation->remaining_amount }}" step="0.001" required></div>
                        <div class="ra-field"><label>طريقة الدفع</label><select name="payment_method"><option value="">غير محدد</option><option value="cash">نقداً</option><option value="bank_transfer">تحويل بنكي</option><option value="card">بطاقة</option><option value="other">أخرى</option></select></div>
                        <div class="ra-field"><label>رقم المرجع</label><input name="reference" maxlength="120"></div>
                        <button class="ra-btn ra-green" type="submit">تسجيل الدفعة</button>
                    </form>
                </div>
                @endif

                <div class="ra-panel"><h3>سجل الدفعات</h3>
                    @if($reservation->payments->isEmpty())<p class="ra-muted">لا توجد دفعات مسجلة.</p>@else
                        <ul>@foreach($reservation->payments as $payment)<li>{{ $payment->created_at->timezone('Asia/Muscat')->format('Y-m-d h:i A') }} — {{ $payment->payment_type==='deposit' ? 'عربون' : 'سداد رصيد' }}: <strong>{{ number_format((float)$payment->amount,3) }} ر.ع</strong> — {{ $payment->payment_method ?: 'طريقة غير محددة' }} @if($payment->reference) ({{ $payment->reference }}) @endif</li>@endforeach</ul>
                    @endif
                </div>
            </div>

            @if($reservation->events->isNotEmpty())
            <div class="ra-history"><details><summary>السجل الزمني للحجز ({{ $reservation->events->count() }})</summary><ul>@foreach($reservation->events as $event)<li>{{ $event->created_at->timezone('Asia/Muscat')->format('Y-m-d h:i A') }} — {{ $event->description }} @if($event->user) <span class="ra-muted">(بواسطة {{ $event->user->name }})</span> @endif</li>@endforeach</ul></details></div>
            @endif
        </section>
    @empty
        <div class="ra-card" style="text-align:center">لا توجد حجوزات مطابقة للبحث.</div>
    @endforelse

    <div class="ra-pagination">{{ $reservations->links() }}</div>
</div>
@endsection
