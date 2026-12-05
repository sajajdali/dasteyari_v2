<div class="dy-lw-root">
<div style="max-width:520px;margin:40px auto;padding:24px;background:#fff;border-radius:16px;box-shadow:0 10px 40px rgba(15,23,42,.08);font-family:Vazirmatn,sans-serif">
    <div style="font-size:12px;color:#64748b">{{ $case->code }}</div>
    <div style="font-size:20px;font-weight:800;margin:6px 0 16px">{{ $case->public_subtitle ?: $case->title }}</div>

    @if($step === 'choice')
        <div style="font-size:14px;margin-bottom:12px">برای اینکه بدانید کمک‌تان به کجا می‌رود، اول یک پرونده را انتخاب کنید — اکنون پرداخت:</div>
        <button wire:click="choose(true)" style="width:100%;min-height:48px;margin-bottom:8px;border:0;border-radius:12px;background:#0f172a;color:#fff;font-family:inherit;font-weight:700">عضویت و پرداخت</button>
        <button wire:click="choose(false)" style="width:100%;min-height:48px;border:1px solid #e2e8f0;border-radius:12px;background:#fff;font-family:inherit;font-weight:700">پرداخت سریع بدون عضویت</button>
    @elseif($step === 'phone')
        <input wire:model="phone" placeholder="شماره موبایل" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin-bottom:10px;font-family:inherit">
        @error('phone') <div style="color:#dc2626;font-size:12px">{{ $message }}</div> @enderror
        <button wire:click="sendCode" style="width:100%;min-height:48px;border:0;border-radius:12px;background:#16a34a;color:#fff;font-family:inherit;font-weight:700">ارسال کد چهاررقمی</button>
    @elseif($step === 'code')
        <input wire:model="otp" maxlength="4" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin-bottom:10px;letter-spacing:6px;text-align:center;font-family:inherit">
        @error('otp') <div style="color:#dc2626;font-size:12px">{{ $message }}</div> @enderror
        <button wire:click="verifyCode" style="width:100%;min-height:48px;border:0;border-radius:12px;background:#0f172a;color:#fff;font-family:inherit;font-weight:700">تأیید کد</button>
    @elseif($step === 'profile')
        <div style="display:grid;gap:8px">
            <input wire:model="first_name" placeholder="نام" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <input wire:model="last_name" placeholder="نام خانوادگی" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <input wire:model="province" placeholder="استان" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <input wire:model="city" placeholder="شهر" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <input wire:model="education" placeholder="تحصیلات" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <button wire:click="saveProfile" style="min-height:48px;border:0;border-radius:12px;background:#16a34a;color:#fff;font-family:inherit;font-weight:700">ادامه به پرداخت</button>
        </div>
    @else
        <input wire:model="amount" placeholder="مبلغ (تومان)" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin-bottom:8px;font-family:inherit">
        <input wire:model="display_name" placeholder="نام نمایشی در فهرست خیرین" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin-bottom:8px;font-family:inherit">
        <label style="display:flex;gap:8px;align-items:center;min-height:44px;font-size:13px">
            <input type="checkbox" wire:model="anon"> ناشناس می‌مانم
        </label>
        <div style="font-size:12px;color:#64748b;margin-bottom:10px">شماره موبایل برای رسید: {{ faDigits($phone) }}</div>
        <button wire:click="pay" style="width:100%;min-height:54px;border:0;border-radius:12px;background:#16a34a;color:#fff;font-family:inherit;font-weight:800">پرداخت و ثبت کمک</button>
    @endif
</div>
</div>
