<?php

namespace App\Livewire\Needy\Auth;

use App\Models\Needy;
use App\Models\User;
use App\Services\Auth\OtpService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.design')]
#[Title('ثبت درخواست کمک')]
class Register extends Component
{
    public string $step = 'phone'; // phone|code|profile

    public string $phone = '';

    public string $otp = '';

    public string $first_name = '';

    public string $last_name = '';

    public string $national_id = '';

    public string $province = '';

    public string $city = '';

    public string $education = '';

    public function sendCode(OtpService $otp): void
    {
        $phone = \App\Services\Sms\ShsmsGateway::normalizeMobile($this->phone);
        if (! $phone) {
            $this->addError('phone', 'شماره موبایل نامعتبر است.');

            return;
        }
        $this->phone = $phone;
        $otp->issue($phone, 'signup', 4);
        $this->step = 'code';
    }

    public function verifyCode(OtpService $otp): void
    {
        try {
            $otp->verify($this->phone, 'signup', $this->otp);
        } catch (\Illuminate\Validation\ValidationException) {
            $this->addError('otp', 'کد واردشده صحیح نیست.');

            return;
        }

        $user = User::query()->where('kind', 'needy')->where('phone', $this->phone)->first();
        if ($user) {
            Auth::guard('needy')->login($user);
            $user->update(['last_login_at' => now(), 'last_login_ip' => request()->ip()]);
            $this->redirect(route('needy.home'), navigate: true);

            return;
        }
        $this->step = 'profile';
    }

    public function register(): void
    {
        $this->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'national_id' => 'required|digits:10',
            'province' => 'required',
            'city' => 'required',
        ]);

        $user = User::query()->create([
            'kind' => 'needy',
            'phone' => $this->phone,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'name' => trim($this->first_name.' '.$this->last_name),
            'education' => $this->education,
            'province' => $this->province,
            'city' => $this->city,
            'active' => true,
        ]);

        Needy::query()->create([
            'user_id' => $user->id,
            'code' => 'DY-'.random_int(2000, 9999),
            'name' => $user->name,
            'national_id' => $this->national_id,
            'phone' => $this->phone,
            'province' => $this->province,
            'city' => $this->city,
            'public_name' => mb_substr($this->last_name, 0, 1).'.',
            'joined_at' => now(),
        ]);

        Auth::guard('needy')->login($user);
        $this->redirect(route('needy.home'), navigate: true);
    }

    public function render()
    {
        return view('livewire.needy.auth.register');
    }
}
