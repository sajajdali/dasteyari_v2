<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <style>body{font-family: DejaVu Sans, sans-serif; font-size:12px; direction:rtl}</style>
</head>
<body>
<h1>رسید پرداخت دست یاری</h1>
<p>کد تراکنش: {{ $tx->code }}</p>
<p>مبلغ: {{ money((int)$tx->amount) }}</p>
<p>وضعیت: {{ $tx->status }}</p>
<p>روش: {{ $tx->way }}</p>
<p>کد پیگیری: {{ $tx->ref }}</p>
<p>تاریخ: {{ jdate($tx->paid_at, 'd F Y — H:i') }}</p>
</body>
</html>
