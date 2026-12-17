<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | لمسة أنوثة</title>
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        :root{--red:#e21b23;--bg:#f4f5f7;--card:#fff;--text:#171717;--muted:#777;--border:#e2e4e7}
        @media(prefers-color-scheme:dark){:root{--bg:#101010;--card:#191919;--text:#f5f5f5;--muted:#aaa;--border:#2e2e2e}}
        body{font-family:Tahoma,Arial,sans-serif;background:var(--bg);color:var(--text);padding:18px}
        .wrap{max-width:980px;margin:auto}
        .top{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:16px;flex-wrap:wrap}
        h1{font-size:20px}h2{font-size:16px;margin-bottom:10px}
        .card{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:16px;margin-bottom:14px}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}
        label{display:block;font-size:12px;color:var(--muted);margin-bottom:4px}
        input,select,textarea{width:100%;padding:10px;border:1px solid var(--border);border-radius:10px;background:var(--bg);color:var(--text);font:inherit}
        textarea{min-height:80px}
        .btn{display:inline-block;background:var(--red);color:#fff;border:0;border-radius:10px;padding:10px 18px;font:inherit;cursor:pointer;text-decoration:none}
        .btn.ghost{background:transparent;color:var(--text);border:1px solid var(--border)}
        table{width:100%;border-collapse:collapse;font-size:13px}
        th,td{padding:9px 8px;border-bottom:1px solid var(--border);text-align:start}
        .ok{background:#e8f7ee;color:#116b35;padding:10px 14px;border-radius:10px;margin-bottom:14px}
        .err{background:#fdeaea;color:#a11;padding:10px 14px;border-radius:10px;margin-bottom:14px}
        .warn{background:#fff6e0;color:#7a5200;padding:10px 14px;border-radius:10px;margin-bottom:14px;font-size:13px}
        .muted{color:var(--muted);font-size:12px}
        .check{display:flex;gap:8px;align-items:flex-start}.check input{width:auto;margin-top:3px}
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <h1>@yield('title')</h1>
        <div>
            <a class="btn ghost" href="{{ route('admin.sales-edit.index') }}">قائمة المبيعات</a>
            <a class="btn ghost" href="{{ route('admin.orders.index') }}">الطلبات</a>
        </div>
    </div>
    @if (session('status'))<div class="ok">{{ session('status') }}</div>@endif
    @if ($errors->any())
        <div class="err">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    @yield('content')
</div>
</body>
</html>
