<?php

namespace App\Livewire\Donor\Auth;

use App\Models\Donor;
use App\Models\User;
use App\Services\Auth\OtpService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest-admin')]
#[Title('ورود خیرین')]
class Login extends Component
{
    public string $step = 'phone'; // phone|code|signup

    public string $phone = '';

    public string $code = '';

    public string $first_name = '';

    public string $last_name = '';

    public string $education = '';

    public string $province = '';

    public string $city = '';

    public string $email = '';

    public string $money_unit = 'toman';

    public bool $accepted = false;

    public function sendCode(OtpService $otp): void
    {
        $phone = \App\Services\Sms\ShsmsGateway::normalizeMobile($this->phone);
        if (! $phone) {
            $this->addError('phone', 'شماره موبایل نامعتبر است.');

            return;
        }
        $this->phone = $phone;
        $otp->issue($phone, 'login', 4);
        $this->step = 'code';
    }

    public function verify(OtpService $otp): void
    {
        try {
            $otp->verify($this->phone, 'login', $this->code);
        } catch (\Illuminate\Validation\ValidationException) {
            $this->addError('code', 'کد واردشده صحیح نیست.');

            return;
        }

        $user = User::query()->where('kind', 'donor')->where('phone', $this->phone)->first();
        if (! $user) {
            $this->step = 'signup';

            return;
        }

        Auth::guard('donor')->login($user);
        $user->update(['last_login_at' => now(), 'last_login_ip' => request()->ip()]);
        $this->redirect(route('donor.dashboard'), navigate: true);
    }

    public function register(): void
    {
        $this->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'province' => 'required',
            'city' => 'required',
            'accepted' => 'accepted',
        ]);

        $user = User::query()->create([
            'kind' => 'donor',
            'phone' => $this->phone,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'name' => trim($this->first_name.' '.$this->last_name),
            'education' => $this->education,
            'province' => $this->province,
            'city' => $this->city,
            'email' => $this->email ?: null,
            'active' => true,
        ]);

        Donor::query()->create([
            'user_id' => $user->id,
            'code' => 'DN-'.random_int(1000, 9999),
            'kind' => 'person',
            'province' => $this->province,
            'city' => $this->city,
            'money_unit' => $this->money_unit,
            'account_state' => 'active',
            'joined_at' => now(),
            'notify' => ['remind_24h' => true, 'case_done' => true, 'new_case_suggest' => true],
        ]);

        Auth::guard('donor')->login($user);
        $this->redirect(route('donor.dashboard'), navigate: true);
    }

    public function render()
    {
        return view('livewire.donor.auth.login', [
            'activeCases' => \App\Models\CaseRequest::query()->whereIn('status', ['published', 'funding'])->count(),
            'donors' => Donor::query()->count(),
        ]);
    }
}
