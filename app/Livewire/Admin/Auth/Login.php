<?php

namespace App\Livewire\Admin\Auth;

use App\Models\User;
use App\Services\Auth\OtpService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest-admin')]
#[Title('ورود به پنل')]
class Login extends Component
{
    public string $login = '';

    public string $password = '';

    public bool $remember = false;

    public bool $needsOtp = false;

    public string $otp = '';

    public ?int $pendingUserId = null;

    public function submit(OtpService $otpService): void
    {
        $this->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim($this->login);
        $user = User::query()
            ->where('kind', 'staff')
            ->where('active', true)
            ->where(function ($q) use ($login) {
                $q->where('email', $login)->orWhere('phone', enDigits($login));
            })
            ->first();

        if (! $user || ! Hash::check($this->password, (string) $user->password)) {
            $this->addError('login', 'اطلاعات ورود نادرست است.');

            return;
        }

        // دو مرحله‌ای فعال است — کد ۶ رقمی
        $this->pendingUserId = $user->id;
        $this->needsOtp = true;
        $otpService->issue($user->phone ?: '09120000000', 'login', 6);
        activity_log($user, 'auth', 'درخواست ورود — ارسال کد دو مرحله‌ای');
    }

    public function verifyOtp(OtpService $otpService): void
    {
        $user = User::query()->findOrFail($this->pendingUserId);
        try {
            $otpService->verify($user->phone ?: '09120000000', 'login', $this->otp);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->addError('otp', 'کد واردشده صحیح نیست.');

            return;
        }

        Auth::guard('admin')->login($user, $this->remember);
        $user->update(['last_login_at' => now(), 'last_login_ip' => request()->ip()]);
        activity_log($user, 'auth', 'ورود موفق به پنل مدیریت');

        $this->redirect(route('admin.dashboard'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.auth.login', [
            'activeCases' => \App\Models\CaseRequest::query()->whereIn('status', ['published', 'funding'])->count(),
            'donors' => \App\Models\Donor::query()->count(),
        ]);
    }
}
