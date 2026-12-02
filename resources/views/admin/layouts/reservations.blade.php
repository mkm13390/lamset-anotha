<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>إدارة حجوزات المنتجات | لمسة أنوثة</title>
<style>
*{box-sizing:border-box}
body{
 margin:0;
 background:#f4f6fa;
 color:#172033;
 font-family:Tahoma,Arial,sans-serif;
}
.admin-header{
 background:#111827;
 color:white;
 padding:20px 28px;
 display:flex;
 justify-content:space-between;
 align-items:center;
 flex-wrap:wrap;
 gap:12px;
}
.admin-header a{
 color:white;
 text-decoration:none;
 background:#374151;
 padding:10px 18px;
 border-radius:10px;
}
.admin-main{
 max-width:1400px;
 margin:auto;
 padding:20px;
}
.admin-main .card{
 box-shadow:0 5px 18px rgba(0,0,0,.08);
}
.admin-main .reservations{
 display:grid;
 grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
 gap:18px;
}
.admin-main .reservation-card{
 margin:0;
}
@media(max-width:768px){
 .admin-header{padding:15px}
 .admin-main{padding:10px}
 .admin-main .reservations{
  grid-template-columns:1fr;
 }
}
</style>
@stack('styles')
</head>
<body>
<header class="admin-header">
<strong>لمسة أنوثة | إدارة حجوزات المنتجات</strong>
<a href="{{ url('/admin') }}">لوحة الإدارة</a>
</header>
<main class="admin-main">
@yield('content')
</main>
@stack('scripts')
</body>
</html>
