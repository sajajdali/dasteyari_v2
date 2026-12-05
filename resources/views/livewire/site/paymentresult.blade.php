<div class="dy-lw-root">
<div style="max-width:560px;margin:48px auto;padding:28px;background:#fff;border-radius:16px;box-shadow:0 12px 40px rgba(15,23,42,.08);font-family:Vazirmatn,sans-serif" dir="rtl">
    @if($ok)
        <div style="font-size:28px;font-weight:800;color:#16a34a;margin-bottom:8px">پرداخت موفق</div>
        <div style="color:#64748b;margin-bottom:18px">کمک شما ثبت شد. رسید به شماره موبایل ارسال می‌شود.</div>
    @else
        <div style="font-size:28px;font-weight:800;color:#dc2626;margin-bottom:8px">پرداخت ناموفق</div>
        <div style="color:#64748b;margin-bottom:18px">چرا پرداخت انجام نشد؟ درگاه بانکی تراکنش را تأیید نکرد. می‌توانید دوباره تلاش کنید.</div>
    @endif
    <div style="border:1px solid #e2e8f0;border-radius:12px;padding:14px;font-size:14px;line-height:2;margin-bottom:16px">
        <div>کد تراکنش: <strong>{{ $tx->code }}</strong></div>
        <div>مبلغ: <strong>{{ faDigits(number_format((int) ($tx->amount / 10))) }} تومان</strong></div>
        <div>وضعیت: {{ $tx->status }}</div>
        <div>مرجع: {{ $tx->ref ?: '—' }}</div>
    </div>
    @if($ok)
        <div style="font-size:13px;color:#334155;margin-bottom:14px">
            <div style="font-weight:700;margin-bottom:6px">از این لحظه چه اتفاقی می‌افتد؟</div>
            مبلغ به پرونده تخصیص می‌یابد و پیشرفت جمع‌آوری به‌روز می‌شود.
        </div>
        @if($tx->request_id)
            <a href="{{ route('site.case', \App\Models\CaseRequest::find($tx->request_id)?->code) }}" style="display:inline-flex;min-height:48px;align-items:center;padding:0 16px;border-radius:12px;background:#0f172a;color:#fff;font-weight:700;text-decoration:none">بازگشت به پرونده</a>
        @endif
    @else
        @if($tx->request_id)
            <a href="{{ route('site.pay', \App\Models\CaseRequest::find($tx->request_id)?->code) }}" style="display:inline-flex;min-height:48px;align-items:center;padding:0 16px;border-radius:12px;background:#16a34a;color:#fff;font-weight:700;text-decoration:none">پرداخت مجدد</a>
        @endif
    @endif
</div>
</div>
