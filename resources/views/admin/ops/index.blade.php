<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>مركز التشغيل | لمسة أنوثة</title>
<style>
:root{--red:#e21b23;--bg:#f4f5f7;--card:#fff;--text:#171717;--muted:#747474;--border:#e4e6e8;--good:#19734b;--warn:#a56a00;--bad:#a52a2a}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--text);font-family:Tahoma,Arial,sans-serif}.wrap{width:min(1240px,94%);margin:24px auto 70px}.top{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:20px}.top h1{margin:0}.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:42px;padding:9px 14px;border-radius:10px;border:1px solid var(--border);background:var(--card);color:var(--text);text-decoration:none;cursor:pointer}.btn.primary{background:var(--red);border-color:var(--red);color:#fff}.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}.card{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:18px;box-shadow:0 8px 28px rgba(0,0,0,.05)}.section{margin-top:20px}.section h2{font-size:18px;margin:0 0 12px}.metric strong{font-size:27px;display:block;margin-top:7px}.metric small,.muted{color:var(--muted)}.health{display:grid;gap:10px}.health-row{display:flex;justify-content:space-between;gap:14px;padding:11px;border:1px solid var(--border);border-radius:10px}.ok{color:var(--good);font-weight:700}.bad{color:var(--bad);font-weight:700}.alerts{display:grid;grid-template-columns:repeat(5,1fr);gap:10px}.alert{display:block;text-decoration:none;color:inherit}.alert strong{font-size:25px;display:block}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:650px}th,td{padding:11px;border-bottom:1px solid var(--border);text-align:right}th{font-size:12px;color:var(--muted)}.money{font-variant-numeric:tabular-nums}.toolbar{display:flex;gap:10px;align-items:end;flex-wrap:wrap}.field label{display:block;font-size:12px;color:var(--muted);margin-bottom:5px}.field input{height:42px;border:1px solid var(--border);border-radius:9px;background:#fff;padding:0 10px}.errors{background:#fff2f2;color:#8f2525;border:1px solid #efcaca;padding:12px;border-radius:10px;white-space:pre-wrap;overflow:auto}.backup-list{display:grid;gap:8px}.backup-item{display:flex;align-items:center;justify-content:space-between;gap:12px;border:1px solid var(--border);padding:10px;border-radius:10px}.registers{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}.reg{border:1px solid var(--border);border-radius:10px;padding:12px}.reg strong{display:block;font-size:20px}.note{padding:12px;border-radius:10px;background:#fff8e6;border:1px solid #f0dfb6;color:#6b5521}@media(max-width:900px){.grid,.alerts{grid-template-columns:1fr 1fr}.registers{grid-template-columns:1fr 1fr}}@media(max-width:560px){.grid,.alerts,.registers{grid-template-columns:1fr}.wrap{width:min(100% - 20px,1240px)}}@media print{.no-print{display:none!important}.wrap{width:100%;margin:0}.card{box-shadow:none}}
</style>
</head>
<body>
<div class="wrap">
    <div class="top no-print">
        <div><h1>مركز تشغيل المتجر</h1><div class="muted">الصحة، التنبيهات، النسخ الاحتياطي، والإغلاق اليومي في صفحة واحدة.</div></div>
        <a class="btn" href="{{ route('admin.dashboard') }}">العودة للوحة التحكم</a>
    </div>

    <section class="section">
        <h2>صحة النظام</h2>
        <div class="card health">
            @foreach($health['checks'] as $check)
                <div class="health-row"><span>{{ $check['name'] }}</span><span class="{{ $check['ok'] ? 'ok' : 'bad' }}">{{ $check['ok'] ? 'سليم' : 'يحتاج انتباه' }} · {{ $check['detail'] }}</span></div>
            @endforeach
        </div>
        @if(!empty($health['recent_errors']))
            <div class="card" style="margin-top:10px"><strong>آخر أخطاء السجل</strong><div class="errors" style="margin-top:10px">{{ implode("\n", $health['recent_errors']) }}</div></div>
        @endif
    </section>

    <section class="section">
        <h2>مركز التنبيهات</h2>
        <div class="alerts">
            @foreach($notifications as $item)
                <a class="card alert" href="{{ $item['href'] }}"><span class="muted">{{ $item['label'] }}</span><strong>{{ $item['count'] }}</strong></a>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="top" style="margin-bottom:10px">
            <h2 style="margin:0">الإغلاق اليومي</h2>
            <div class="toolbar no-print">
                <form method="GET" action="{{ route('admin.ops.index') }}" class="toolbar">
                    <div class="field"><label>التاريخ</label><input type="date" name="date" value="{{ $date }}"></div>
                    <button class="btn" type="submit">عرض</button>
                </form>
                <button class="btn" type="button" onclick="window.print()">طباعة التقرير</button>
            </div>
        </div>

        <div class="grid">
            <div class="card metric"><span class="muted">مبيعات المتجر</span><strong class="money">{{ number_format($dailyClose['online_sales'],3) }} ر.ع</strong></div>
            <div class="card metric"><span class="muted">مبيعات POS</span><strong class="money">{{ number_format($dailyClose['pos_gross'],3) }} ر.ع</strong></div>
            <div class="card metric"><span class="muted">المرتجعات</span><strong class="money">{{ number_format($dailyClose['refunds'],3) }} ر.ع</strong></div>
            <div class="card metric"><span class="muted">المصروفات</span><strong class="money">{{ number_format($dailyClose['expenses'],3) }} ر.ع</strong></div>
        </div>

        <div class="card" style="margin-top:12px">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>نقدي POS</th><th>بطاقة POS</th><th>تحويل POS</th><th>أخرى</th><th>صافي المبيعات</th><th>الصافي بعد المصروفات</th></tr></thead>
                    <tbody><tr>
                        <td>{{ number_format($dailyClose['cash'],3) }} ر.ع</td>
                        <td>{{ number_format($dailyClose['card'],3) }} ر.ع</td>
                        <td>{{ number_format($dailyClose['transfer'],3) }} ر.ع</td>
                        <td>{{ number_format($dailyClose['other'],3) }} ر.ع</td>
                        <td><strong>{{ number_format($dailyClose['net_sales'],3) }} ر.ع</strong></td>
                        <td><strong>{{ number_format($dailyClose['net_after_expenses'],3) }} ر.ع</strong></td>
                    </tr></tbody>
                </table>
            </div>
        </div>

        @if(count($dailyClose['cash_registers']))
            <h2 style="margin-top:16px">أرصدة الخزائن الحالية</h2>
            <div class="registers">
                @foreach($dailyClose['cash_registers'] as $register)
                    <div class="reg"><span class="muted">{{ $register['name'] }} · {{ $register['type'] }}</span><strong>{{ number_format($register['balance'],3) }} ر.ع</strong></div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="section no-print">
        <h2>النسخ الاحتياطي</h2>
        <div class="card">
            <div class="note">النسخة تشمل قاعدة البيانات والملفات المهمة، ولا تتضمن ملف <b>.env</b> أو كلمات المرور السرية بصورتها الأصلية.</div>
            <form method="POST" action="{{ route('admin.ops.backup') }}" style="margin-top:12px">
                @csrf
                <button class="btn primary" type="submit">إنشاء وتنزيل نسخة احتياطية الآن</button>
            </form>
            @if(count($backups))
                <div class="backup-list" style="margin-top:15px">
                    @foreach($backups as $backup)
                        <div class="backup-item"><div><strong>{{ $backup['name'] }}</strong><div class="muted">{{ number_format($backup['size']/1024,1) }} KB · {{ date('Y-m-d H:i',$backup['modified']) }}</div></div><a class="btn" href="{{ route('admin.ops.backup.download',$backup['name']) }}">تنزيل</a></div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</div>
</body>
</html>
