<div class="dy-lw-root">
<div style="max-width:420px;margin:48px auto;padding:24px;background:#fff;border-radius:16px;box-shadow:0 12px 40px rgba(15,23,42,.1);font-family:Vazirmatn,sans-serif;text-align:center" dir="rtl">
    <div style="font-size:13px;color:#64748b">درگاه آزمایشی (Fake)</div>
    <div style="font-size:22px;font-weight:800;margin:8px 0">{{ $tx->code }}</div>
    <div style="font-size:18px;margin-bottom:18px">{{ faDigits(number_format((int) ($tx->amount / 10))) }} تومان</div>
    <button wire:click="succeed" style="width:100%;min-height:48px;margin-bottom:8px;border:0;border-radius:12px;background:#16a34a;color:#fff;font-family:inherit;font-weight:800">پرداخت موفق</button>
    <button wire:click="fail" style="width:100%;min-height:48px;border:1px solid #e2e8f0;border-radius:12px;background:#fff;font-family:inherit;font-weight:700;color:#dc2626">پرداخت ناموفق</button>
</div>
</div>
