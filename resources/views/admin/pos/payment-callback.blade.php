<!doctype html>
<html dir="rtl" lang="ar">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $cancelled ? 'إلغاء الدفع' : 'تم الدفع' }}</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;background:#f8fafc;direction:rtl}
.card{background:#fff;border-radius:16px;padding:40px 32px;text-align:center;box-shadow:0 4px 24px rgba(0,0,0,.08);max-width:360px;width:90%}
.icon{font-size:56px;margin-bottom:16px}
h2{font-size:1.4rem;margin-bottom:8px}
p{color:#64748b;font-size:.95rem;margin-bottom:20px}
button{background:#1e40af;color:#fff;border:none;padding:12px 28px;border-radius:10px;font-size:1rem;cursor:pointer}
button:hover{background:#1d4ed8}
</style>
</head>
<body>
<div class="card">
    @if($cancelled)
        <div class="icon">❌</div>
        <h2>تم إلغاء الدفع</h2>
        <p>يمكنك إغلاق هذه الصفحة والمحاولة مرة أخرى.</p>
    @else
        <div class="icon">✅</div>
        <h2>تمت عملية الدفع بنجاح</h2>
        <p>يمكنك إغلاق هذه الصفحة.</p>
    @endif
    <button onclick="window.close()">إغلاق</button>
</div>
<script>
// Auto-close after 3 seconds (or just notify opener)
if (window.opener) {
    window.opener.postMessage({
        type: 'thawani_callback',
        cancelled: {{ $cancelled ? 'true' : 'false' }}
    }, '*');
    setTimeout(() => window.close(), 2000);
}
</script>
</body>
</html>
