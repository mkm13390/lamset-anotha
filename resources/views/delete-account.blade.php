<!DOCTYPE html> <html lang="ar"> <head> <meta 
charset="UTF-8"> <title>حذف الحساب</title> @include('partials.national-day-theme')
</head> 
<body> <h1>طلب حذف البيانات</h1> <p>لطلب حذف حسابك 
وبياناتك، تواصل معنا عبر البريد:</p> 
<p>info@store.lamstanotha.com</p> </body>
</html>
nano routes/web.php
Route::view('/delete-account', 'delete-account');
