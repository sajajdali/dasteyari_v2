{{-- design-source-ref: design.admin.login (raw design kept under resources/views/design; JS handlers not Blade-safe) --}}
<div class="dy-lw-root">
<div style="min-height:100vh;display:grid;grid-template-columns:1.1fr .9fr;">
    <div style="display:flex;align-items:center;justify-content:center;padding:40px 24px;">
        <div style="width:100%;max-width:420px;background:#fff;border-radius:18px;padding:28px;box-shadow:0 10px 40px rgba(15,23,42,.06);">
            <div style="font-size:13px;color:#64748b;margin-bottom:6px">پنل مدیریت خیریه</div>
            <div style="font-size:24px;font-weight:800;margin-bottom:8px">ورود به پنل</div>
            <div style="font-size:13px;color:#64748b;margin-bottom:22px">شماره موبایل یا ایمیل و گذرواژه خود را وارد کنید.</div>

            @if(!$needsOtp)
                <form wire:submit="submit">
                    <label style="display:block;font-size:12px;margin-bottom:6px">شماره موبایل یا ایمیل</label>
                    <input wire:model="login" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin-bottom:12px;font-family:inherit">
                    @error('login') <div style="color:#dc2626;font-size:12px;margin-bottom:8px">{{ $message }}</div> @enderror

                    <label style="display:block;font-size:12px;margin-bottom:6px">گذرواژه</label>
                    <input type="password" wire:model="password" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin-bottom:12px;font-family:inherit">

                    <label style="display:flex;align-items:center;gap:8px;min-height:44px;font-size:13px">
                        <input type="checkbox" wire:model="remember"> من را به خاطر بسپار
                    </label>

                    <div style="display:flex;justify-content:space-between;align-items:center;margin:8px 0 18px;font-size:12px">
                        <a href="{{ route('admin.forgot') }}" style="color:#2563eb">گذرواژه را فراموش کردم</a>
                        <span style="color:#16a34a">ورود دو مرحله‌ای فعال است</span>
                    </div>

                    <button type="submit" style="width:100%;min-height:48px;border:0;border-radius:12px;background:#0f172a;color:#fff;font-family:inherit;font-weight:700;cursor:pointer">ورود</button>
                </form>
            @else
                <form wire:submit="verifyOtp">
                    <div style="font-size:13px;color:#64748b;margin-bottom:12px">کد ۶ رقمی ارسال‌شده را وارد کنید.</div>
                    <input wire:model="otp" maxlength="6" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin-bottom:12px;font-family:inherit;letter-spacing:6px;text-align:center">
                    @error('otp') <div style="color:#dc2626;font-size:12px;margin-bottom:8px">{{ $message }}</div> @enderror
                    <button type="submit" style="width:100%;min-height:48px;border:0;border-radius:12px;background:#16a34a;color:#fff;font-family:inherit;font-weight:700;cursor:pointer">تأیید و ورود</button>
                </form>
            @endif

            <div style="margin-top:18px;font-size:11px;color:#94a3b8;text-align:center">دسترسی این پنل محدود به پرسنل مجاز است. سامانه فعال — نسخه ۳٫۰</div>
        </div>
    </div>
    <div style="display:flex;align-items:center;justify-content:center;padding:40px;background:radial-gradient(circle at 30% 20%, #bbf7d0, transparent 40%), #0b1220;color:#fff;">
        <div style="max-width:380px">
            <div style="font-size:28px;font-weight:800;line-height:1.5;margin-bottom:18px">با هم، امید را زنده نگه داریم</div>
            <div style="display:grid;gap:12px">
                <div style="background:rgba(255,255,255,.08);border-radius:12px;padding:14px">
                    <div style="opacity:.7;font-size:12px">پرونده فعال</div>
                    <div style="font-size:22px;font-weight:800">{{ faDigits($activeCases) }}</div>
                </div>
                <div style="background:rgba(255,255,255,.08);border-radius:12px;padding:14px">
                    <div style="opacity:.7;font-size:12px">خیر همراه</div>
                    <div style="font-size:22px;font-weight:800">{{ faDigits($donors) }}</div>
                </div>
                <div style="background:rgba(255,255,255,.08);border-radius:12px;padding:14px">
                    <div style="opacity:.7;font-size:12px">پرداخت به‌موقع</div>
                    <div style="font-size:22px;font-weight:800">{{ faDigits('۹۲') }}٪</div>
                </div>
            </div>
            <div style="margin-top:22px;font-size:13px;opacity:.8">پشتیبانی: {{ faDigits(setting('support_phone', '021-91002233')) }}</div>
        </div>
    </div>
</div>
</div>
