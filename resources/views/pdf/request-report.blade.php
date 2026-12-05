<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; direction: rtl; }
        h1 { font-size: 16px; }
        .box { border: 1px solid #ccc; padding: 8px; margin-bottom: 10px; }
    </style>
</head>
<body>
<h1>گزارش رسمی پرونده حمایتی — محرمانه</h1>
<div class="box">کد پرونده: {{ $request->code }} — {{ $request->title }}</div>
<div class="box">
    <strong>۱ مشخصات</strong><br>
    نیازمند: {{ $request->needy?->name }} — شهر: {{ $request->needy?->city }} — گروه: {{ $request->needGroup?->title }}
</div>
<div class="box">
    <strong>۲ خلاصه مالی</strong><br>
    مبلغ: {{ money((int)$request->amount) }} — تأمین‌شده: {{ money((int)$request->amount_funded) }} — مانده: {{ money($request->remainingAmount()) }}
</div>
<div class="box">
    <strong>۵ پرداخت‌ها</strong><br>
    @foreach($request->transactions as $tx)
        {{ $tx->code }} — {{ money((int)$tx->amount) }} — {{ $tx->status }} — {{ $tx->way }}<br>
    @endforeach
</div>
<div class="box">
    <strong>۸ تاریخچه رویدادها</strong><br>
    @foreach($request->events as $e)
        {{ $e->action_key }} — {{ $e->actor_name }} — {{ $e->reason_text }}<br>
    @endforeach
</div>
<p>مهر و امضای مدیر پرونده / تأیید واحد مالی</p>
</body>
</html>
