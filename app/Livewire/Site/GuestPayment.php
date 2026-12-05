<?php

namespace App\Livewire\Site;

use App\Models\CaseRequest;
use App\Services\Auth\OtpService;
use App\Services\Finance\GatewayPaymentService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.design')]
#[Title('پرداخت کمک')]
class GuestPayment extends Component
{
    public string $code;

    public string $step = 'choice'; // choice|phone|code|profile|pay

    public string $phone = '';

    public string $otp = '';

    public string $first_name = '';

    public string $last_name = '';

    public string $province = '';

    public string $city = '';

    public string $education = '';

    public string $amount = '';

    public string $display_name = '';

    public bool $anon = false;

    public bool $asMember = false;

    public function mount(string $code): void
    {
        $this->code = $code;
        CaseRequest::query()->where('code', $code)->whereIn('status', ['published', 'funding'])->firstOrFail();
    }

    public function choose(bool $member): void
    {
        $this->asMember = $member;
        $this->step = 'phone';
    }

    public function sendCode(OtpService $otp): void
    {
        $phone = \App\Services\Sms\ShsmsGateway::normalizeMobile($this->phone);
        if (! $phone) {
            $this->addError('phone', 'شماره موبایل نامعتبر است.');

            return;
        }
        $this->phone = $phone;
        $otp->issue($phone, $this->asMember ? 'signup' : 'guest_receipt', 4);
        $this->step = 'code';
    }

    public function verifyCode(OtpService $otp): void
    {
        try {
            $otp->verify($this->phone, $this->asMember ? 'signup' : 'guest_receipt', $this->otp);
        } catch (\Illuminate\Validation\ValidationException) {
            $this->addError('otp', 'کد واردشده صحیح نیست.');

            return;
        }
        $this->step = $this->asMember ? 'profile' : 'pay';
    }

    public function saveProfile(): void
    {
        $this->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'province' => 'required',
            'city' => 'required',
        ]);
        $this->step = 'pay';
    }

    public function pay(GatewayPaymentService $payments)
    {
        $request = CaseRequest::query()->where('code', $this->code)->firstOrFail();
        $amountToman = (int) enDigits($this->amount);
        $amountRial = $amountToman * 10;
        $started = $payments->startGuestPayment($request, $amountRial, [
            'guest_phone' => $this->phone,
            'payer_name' => trim($this->first_name.' '.$this->last_name) ?: null,
            'display_name' => $this->anon ? null : ($this->display_name ?: trim($this->first_name.' '.$this->last_name)),
            'anon' => $this->anon,
            'ref_code' => request('ref'),
        ]);

        return redirect()->away($started['redirect_url']);
    }

    public function render()
    {
        return view('livewire.site.guest-payment', [
            'case' => CaseRequest::query()->with('needy')->where('code', $this->code)->firstOrFail(),
        ]);
    }
}
