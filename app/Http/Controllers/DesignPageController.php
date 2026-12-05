<?php

namespace App\Http\Controllers;

use App\Support\DesignHtml;
use Illuminate\Http\Response;

/**
 * Serves pixel-perfect design-source *.dc.html via the DC runtime.
 */
class DesignPageController extends Controller
{
    public function siteHome(): Response
    {
        return $this->html(DesignHtml::render('سایت دست یاری.dc.html'));
    }

    public function siteCases(): Response
    {
        return $this->html(DesignHtml::render('پروندهها.dc.html'));
    }

    public function siteCase(): Response
    {
        return $this->html(DesignHtml::render('جزئیات پرونده.dc.html'));
    }

    public function siteGroups(): Response
    {
        return $this->html(DesignHtml::render('پرونده های گروه.dc.html'));
    }

    public function siteCampaigns(): Response
    {
        return $this->html(DesignHtml::render('کمپین ها.dc.html'));
    }

    public function siteCampaign(): Response
    {
        return $this->html(DesignHtml::render('کمپین ها.dc.html'));
    }

    public function siteFinance(): Response
    {
        return $this->html(DesignHtml::render('شفافیت مالی.dc.html'));
    }

    public function siteAbout(): Response
    {
        return $this->html(DesignHtml::render('درباره ما.dc.html'));
    }

    public function siteTerms(): Response
    {
        return $this->html(DesignHtml::render('قوانین و حریم خصوصی.dc.html'));
    }

    public function sitePaymentResult(): Response
    {
        return $this->html(DesignHtml::render('نتیجه پرداخت.dc.html'));
    }

    public function siteRequest(): Response
    {
        return $this->html(DesignHtml::render('ثبت درخواست کمک.dc.html'));
    }

    public function donorLogin(): Response
    {
        return $this->html(DesignHtml::render('ورود خیرین دست یاری.dc.html'));
    }

    public function donorPanel(): Response
    {
        return $this->html(DesignHtml::render('پنل خیرین دست یاری.dc.html'));
    }

    public function needyPanel(): Response
    {
        return $this->html(DesignHtml::render('پنل نیازمندان.dc.html'));
    }

    public function adminLogin(): Response
    {
        return $this->html(DesignHtml::render(
            'پنل مدیریت دست یاری.dc.html',
            DesignHtml::adminFlags('isLogin', ['hasShell' => false])
        ));
    }

    public function adminForgot(): Response
    {
        return $this->html(DesignHtml::render(
            'پنل مدیریت دست یاری.dc.html',
            DesignHtml::adminFlags('isForgot', ['hasShell' => false])
        ));
    }

    public function admin(string $screen = 'isDash'): Response
    {
        return $this->html(DesignHtml::render(
            'پنل مدیریت دست یاری.dc.html',
            DesignHtml::adminFlags($screen)
        ));
    }

    private function html(string $html): Response
    {
        return response($html, 200)->header('Content-Type', 'text/html; charset=UTF-8');
    }
}
