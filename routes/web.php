<?php

use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DesignPageController;
use Illuminate\Support\Facades\Route;

$design = DesignPageController::class;

/*
| Pixel-perfect surfaces from resources/design-normalized/*.dc.html
| Auth still uses session guards; panel pages render the matching design screen.
*/

Route::get('/', [$design, 'siteHome'])->name('site.home');
Route::get('/cases', [$design, 'siteCases'])->name('site.cases');
Route::get('/cases/{code}', [$design, 'siteCase'])->name('site.case');
Route::get('/groups', [$design, 'siteGroups'])->name('site.groups');
Route::get('/campaigns', [$design, 'siteCampaigns'])->name('site.campaigns');
Route::get('/campaigns/{slug}', [$design, 'siteCampaign'])->name('site.campaign');
Route::get('/finance', [$design, 'siteFinance'])->name('site.finance');
Route::get('/about', [$design, 'siteAbout'])->name('site.about');
Route::get('/terms', [$design, 'siteTerms'])->name('site.terms');
Route::get('/payment/result/{code}', [$design, 'sitePaymentResult'])->name('site.payment.result');
Route::get('/pay/{code}', [$design, 'siteCase'])->name('site.pay');
Route::get('/payment/fake/{code}', [$design, 'sitePaymentResult'])->name('site.payment.fake');
Route::get('/request', [$design, 'siteRequest'])->name('site.request');

Route::prefix('admin')->name('admin.')->group(function () use ($design) {
    Route::get('/login', [$design, 'adminLogin'])->name('login');
    Route::get('/forgot', [$design, 'adminForgot'])->name('forgot');

    Route::middleware('auth:admin')->group(function () use ($design) {
        Route::get('/', fn () => app($design)->admin('isDash'))->name('dashboard');
        Route::get('/mytasks', fn () => app($design)->admin('isMyTasks'))->name('mytasks');
        Route::get('/intake', fn () => app($design)->admin('isIntake'))->name('intake');
        Route::get('/intake/{id}', fn () => app($design)->admin('isInDetail'))->name('intake.show');
        Route::get('/needies', fn () => app($design)->admin('isList'))->name('needies');
        Route::get('/needies/create', fn () => app($design)->admin('isNew'))->name('needies.create');
        Route::get('/needies/{id}', fn () => app($design)->admin('isProfile'))->name('needies.show');
        Route::get('/requests/{id}', fn () => app($design)->admin('isReqDetail'))->name('requests.show');
        Route::get('/requests/{id}/report', fn () => app($design)->admin('isReqReport'))->name('requests.report');
        Route::get('/queue', fn () => app($design)->admin('isQueue'))->name('queue');
        Route::get('/reassign', fn () => app($design)->admin('isReassign'))->name('reassign');
        Route::get('/orphans', fn () => app($design)->admin('isOrphans'))->name('orphans');
        Route::get('/donors', fn () => app($design)->admin('isDonors'))->name('donors');
        Route::get('/donors/{id}', fn () => app($design)->admin('isDonorProfile'))->name('donors.show');
        Route::get('/supporters', fn () => app($design)->admin('isSupportersPage'))->name('supporters');
        Route::get('/supporters/create', fn () => app($design)->admin('isSupporterNew'))->name('supporters.create');
        Route::get('/supporters/{id}', fn () => app($design)->admin('isSupporterProfile'))->name('supporters.show');
        Route::get('/overdue', fn () => app($design)->admin('isOverdue'))->name('overdue');
        Route::get('/payments', fn () => app($design)->admin('isPayments'))->name('payments');
        Route::get('/campaigns', fn () => app($design)->admin('isCampaigns'))->name('campaigns');
        Route::get('/campaigns/create', fn () => app($design)->admin('isCampaignNew'))->name('campaigns.create');
        Route::get('/campaigns/{id}', fn () => app($design)->admin('isCampaign'))->name('campaigns.show');
        Route::get('/broadcast', fn () => app($design)->admin('isBroadcast'))->name('broadcast');
        Route::get('/broadcast/{id}', fn () => app($design)->admin('isBcDetail'))->name('broadcast.show');
        Route::get('/fund', fn () => app($design)->admin('isFund'))->name('fund');
        Route::get('/reports', fn () => app($design)->admin('isReports'))->name('reports');
        Route::get('/tickets', fn () => app($design)->admin('isTickets'))->name('tickets');
        Route::get('/news', fn () => app($design)->admin('isNews'))->name('news');
        Route::get('/users', fn () => app($design)->admin('isUsers'))->name('users');
        Route::get('/tasks', fn () => app($design)->admin('isTasks'))->name('tasks');
        Route::get('/sms', fn () => app($design)->admin('isSms'))->name('sms');
        Route::get('/logs', fn () => app($design)->admin('isLogs'))->name('logs');
        Route::get('/settings', fn () => app($design)->admin('isSettings'))->name('settings');
        Route::get('/settings/{key}', fn () => app($design)->admin('isSettingsDetail'))->name('settings.show');
        Route::get('/me', fn () => app($design)->admin('isMe'))->name('me');
        Route::get('/notifs', fn () => app($design)->admin('isNotifs'))->name('notifs');
    });
});

Route::prefix('donor')->name('donor.')->group(function () use ($design) {
    Route::get('/login', [$design, 'donorLogin'])->name('login');
    Route::middleware('auth:donor')->group(function () use ($design) {
        Route::get('/', [$design, 'donorPanel'])->name('dashboard');
        Route::get('/pledges', [$design, 'donorPanel'])->name('pledges');
        Route::get('/people', [$design, 'donorPanel'])->name('people');
        Route::get('/payments', [$design, 'donorPanel'])->name('payments');
        Route::get('/fund', [$design, 'donorPanel'])->name('fund');
        Route::get('/tickets', [$design, 'donorPanel'])->name('tickets');
        Route::get('/profile', [$design, 'donorPanel'])->name('profile');
    });
});

Route::prefix('needy')->name('needy.')->group(function () use ($design) {
    Route::middleware('auth:needy')->group(function () use ($design) {
        Route::get('/', [$design, 'needyPanel'])->name('home');
        Route::get('/requests', [$design, 'needyPanel'])->name('requests');
        Route::get('/aids', [$design, 'needyPanel'])->name('aids');
        Route::get('/tickets', [$design, 'needyPanel'])->name('tickets');
        Route::get('/profile', [$design, 'needyPanel'])->name('profile');
    });
});

Route::post('/admin/logout', [LogoutController::class, 'admin'])->name('admin.logout');
Route::post('/donor/logout', [LogoutController::class, 'donor'])->name('donor.logout');
Route::post('/needy/logout', [LogoutController::class, 'needy'])->name('needy.logout');
