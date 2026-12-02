<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>الانتقال إلى الدفع الآمن</title>
</head>
<body>
    <p style="font-family: sans-serif; text-align: center; margin-top: 4rem;">
        جارٍ تحويلك إلى بوابة الدفع الآمنة لبنك مسقط…
    </p>
    <form id="bank-muscat-form" method="post" action="{{ $gatewayUrl }}">
        <input type="hidden" name="encRequest" value="{{ $encRequest }}">
        <input type="hidden" name="access_code" value="{{ $accessCode }}">
        <noscript><button type="submit">المتابعة إلى الدفع</button></noscript>
    </form>
    <script>
        document.getElementById('bank-muscat-form').submit();
    </script>
</body>
</html>
