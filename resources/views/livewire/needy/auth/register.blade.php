<div class="dy-lw-root">
<div style="max-width:480px;margin:40px auto;padding:24px;background:#fff;border-radius:16px;box-shadow:0 10px 40px rgba(15,23,42,.08);font-family:Vazirmatn,sans-serif" dir="rtl">
    <div style="font-size:22px;font-weight:800;margin-bottom:6px">ثبت درخواست کمک</div>
    <div style="font-size:13px;color:#64748b;margin-bottom:16px">ورود / عضویت نیازمند با کد یک‌بارمصرف</div>

    @if($step === 'phone')
        <input wire:model="phone" placeholder="شماره موبایل" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin-bottom:10px;font-family:inherit">
        @error('phone') <div style="color:#dc2626;font-size:12px;margin-bottom:8px">{{ $message }}</div> @enderror
        <button wire:click="sendCode" style="width:100%;min-height:48px;border:0;border-radius:12px;background:#0f172a;color:#fff;font-family:inherit;font-weight:700">ارسال کد</button>
        <div style="font-size:12px;color:#64748b;margin-top:10px">نمونه seeded: ۰۹۱۲۱۱۱۲۲۳۳</div>
    @elseif($step === 'code')
        <input wire:model="otp" maxlength="4" placeholder="کد چهاررقمی" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin-bottom:10px;letter-spacing:6px;text-align:center;font-family:inherit">
        @error('otp') <div style="color:#dc2626;font-size:12px;margin-bottom:8px">{{ $message }}</div> @enderror
        <button wire:click="verifyCode" style="width:100%;min-height:48px;border:0;border-radius:12px;background:#16a34a;color:#fff;font-family:inherit;font-weight:700">تأیید کد</button>
        <div style="font-size:12px;color:#64748b;margin-top:10px">کد: <code>php artisan otp:latest {{ $phone }}</code></div>
    @else
        <div style="display:grid;gap:8px">
            <input wire:model="first_name" placeholder="نام" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <input wire:model="last_name" placeholder="نام خانوادگی" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <input wire:model="national_id" placeholder="کد ملی" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <input wire:model="province" placeholder="استان" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <input wire:model="city" placeholder="شهر" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <input wire:model="education" placeholder="تحصیلات" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <button wire:click="register" style="min-height:48px;border:0;border-radius:12px;background:#16a34a;color:#fff;font-family:inherit;font-weight:700">ادامه</button>
        </div>
    @endif
</div>
</div>
