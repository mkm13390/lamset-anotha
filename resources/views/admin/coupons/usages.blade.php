<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>سجل استخدامات الكوبون | لمسة أنوثة</title>
    <style>
        *{box-sizing:border-box}body{margin:0;padding:24px;background:#f4f5f7;color:#171717;font-family:Arial,"Segoe UI",sans-serif}
        .wrap{max-width:1100px;margin:auto}.head,.card{background:#fff;border:1px solid #e2e4e7;border-radius:14px;padding:20px;margin-bottom:16px}
        .head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
        h1{font-size:22px;margin:0 0 8px}p{margin:0;color:#666}.btn{display:inline-block;padding:10px 14px;border-radius:9px;background:#171717;color:#fff;text-decoration:none}
        .table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:750px}th,td{padding:12px;border-bottom:1px solid #eee;text-align:right}th{background:#fafafa}
        .muted{color:#777;font-size:13px}.empty{text-align:center;padding:30px;color:#777}.pagination{margin-top:18px}
        @media(max-width:600px){body{padding:12px}.head,.card{padding:14px}}
    </style>
</head>
<body>
<div class="wrap">
    <header class="head">
        <div>
            <h1>سجل استخدامات الكوبون: {{ $coupon->code }}</h1>
            <p>كل طلب استخدم هذا الكوبون، مع العميل وقيمة الخصم والمبيعات.</p>
        </div>
        <a class="btn" href="{{ route('admin.coupons.index') }}">العودة للكوبونات</a>
    </header>

    <section class="card">
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>رقم الطلب</th>
                    <th>العميل</th>
                    <th>الهاتف</th>
                    <th>قيمة الطلب</th>
                    <th>قيمة الخصم</th>
                </tr>
                </thead>
                <tbody>
                @forelse($usages as $usage)
                    @php
                        $customerName = $usage->user?->name ?: trim(($usage->order?->first_name ?? '').' '.($usage->order?->last_name ?? ''));
                    @endphp
                    <tr>
                        <td>{{ $usage->used_at?->format('Y-m-d H:i') ?? '—' }}</td>
                        <td>{{ $usage->order?->order_number ?? '—' }}</td>
                        <td>{{ $customerName !== '' ? $customerName : 'زائر' }}</td>
                        <td>{{ $usage->order?->phone ?? '—' }}</td>
                        <td>{{ number_format((float)($usage->order?->total ?? 0), 3) }} ر.ع</td>
                        <td>{{ number_format((float)$usage->discount_amount, 3) }} ر.ع</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">لا توجد استخدامات مسجلة لهذا الكوبون حتى الآن.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $usages->links() }}</div>
    </section>
</div>
</body>
</html>
