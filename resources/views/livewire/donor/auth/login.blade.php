{{-- design-source-ref: design.donor-login.full --}}
<div class="dy-lw-root">
<div style="min-height:100vh;display:grid;grid-template-columns:1fr 1fr">
    <div style="display:flex;align-items:center;justify-content:center;padding:32px">
        <div style="width:100%;max-width:420px;background:#fff;border-radius:18px;padding:28px;box-shadow:0 10px 40px rgba(15,23,42,.06)">
            <div style="font-size:24px;font-weight:800;margin-bottom:8px">ورود خیرین دست یاری</div>
            <div style="font-size:13px;color:#64748b;margin-bottom:18px">فقط با کد یک‌بارمصرف</div>

            @if($step === 'phone')
                <form wire:submit="sendCode">
                    <label style="font-size:12px">شماره موبایل</label>
                    <input wire:model="phone" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin:8px 0 12px;font-family:inherit">
                    @error('phone') <div style="color:#dc2626;font-size:12px">{{ $message }}</div> @enderror
                    <button style="width:100%;min-height:48px;border:0;border-radius:12px;background:#0f172a;color:#fff;font-family:inherit;font-weight:700">ارسال کد</button>
                </form>
            @elseif($step === 'code')
                <form wire:submit="verify">
                    <label style="font-size:12px">کد چهار رقمی</label>
                    <input wire:model="code" maxlength="4" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin:8px 0 12px;font-family:inherit;letter-spacing:6px;text-align:center">
                    @error('code') <div style="color:#dc2626;font-size:12px">{{ $message }}</div> @enderror
                    <button style="width:100%;min-height:48px;border:0;border-radius:12px;background:#16a34a;color:#fff;font-family:inherit;font-weight:700">تأیید کد</button>
                </form>
            @else
                <form wire:submit="register" style="display:grid;gap:10px">
                    <input wire:model="first_name" placeholder="نام" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
                    <input wire:model="last_name" placeholder="نام خانوادگی" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
                    <input wire:model="education" placeholder="تحصیلات" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
                    <input wire:model="province" placeholder="استان" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
                    <input wire:model="city" placeholder="شهر" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
                    <input wire:model="email" placeholder="ایمیل (اختیاری)" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
                    <select wire:model="money_unit" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
                        <option value="toman">مبنای پولی: تومان</option>
                        <option value="rial">مبنای پولی: ریال</option>
                    </select>
                    <label style="display:flex;gap:8px;align-items:center;min-height:44px;font-size:13px">
                        <input type="checkbox" wire:model="accepted"> قوانین را می‌پذیرم
                    </label>
                    <button style="min-height:48px;border:0;border-radius:12px;background:#0f172a;color:#fff;font-family:inherit;font-weight:700">ثبت عضویت</button>
                </form>
            @endif
        </div>
    </div>
    <div style="background:#052e16;color:#fff;display:flex;align-items:center;justify-content:center;padding:40px">
        <div style="max-width:360px">
            <div style="font-size:26px;font-weight:800;line-height:1.6;margin-bottom:18px">هر کمک شما، یک زندگی را تغییر می‌دهد</div>
            <div style="display:grid;gap:10px">
                <div style="background:rgba(255,255,255,.08);border-radius:12px;padding:12px">پرونده فعال: {{ faDigits($activeCases) }}</div>
                <div style="background:rgba(255,255,255,.08);border-radius:12px;padding:12px">خیر همراه: {{ faDigits($donors) }}</div>
                <div style="background:rgba(255,255,255,.08);border-radius:12px;padding:12px">پشتیبانی: {{ faDigits(setting('support_phone','021-91002233')) }}</div>
            </div>
        </div>
    </div>
</div>

{{-- @include('design.donor-login.full') available in resources/views/design --}}
</div>
