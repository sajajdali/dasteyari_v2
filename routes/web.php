<?php

use App\Livewire\Admin\Auth\Forgot as AdminForgot;
use App\Livewire\Admin\Auth\Login as AdminLogin;
use App\Livewire\Admin\Broadcast\Index as AdminBroadcast;
use App\Livewire\Admin\Broadcast\Show as AdminBroadcastShow;
use App\Livewire\Admin\Campaigns\Create as AdminCampaignCreate;
use App\Livewire\Admin\Campaigns\Index as AdminCampaigns;
use App\Livewire\Admin\Campaigns\Show as AdminCampaignShow;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\Donors\Index as AdminDonors;
use App\Livewire\Admin\Donors\Show as AdminDonorShow;
use App\Livewire\Admin\Fund\Index as AdminFund;
use App\Livewire\Admin\Intake\Index as AdminIntake;
use App\Livewire\Admin\Intake\Show as AdminIntakeShow;
use App\Livewire\Admin\Logs\Index as AdminLogs;
use App\Livewire\Admin\MyTasks as AdminMyTasks;
use App\Livewire\Admin\Needies\Create as AdminNeedyCreate;
use App\Livewire\Admin\Needies\Index as AdminNeedies;
use App\Livewire\Admin\Needies\Show as AdminNeedyShow;
use App\Livewire\Admin\News\Index as AdminNews;
use App\Livewire\Admin\Notifications\Index as AdminNotifs;
use App\Livewire\Admin\Orphans\Index as AdminOrphans;
use App\Livewire\Admin\Overdue\Index as AdminOverdue;
use App\Livewire\Admin\Payments\Index as AdminPayments;
use App\Livewire\Admin\Profile\Me as AdminMe;
use App\Livewire\Admin\Queue\Index as AdminQueue;
use App\Livewire\Admin\Reassign\Index as AdminReassign;
use App\Livewire\Admin\Reports\Index as AdminReports;
use App\Livewire\Admin\Requests\Report as AdminRequestReport;
use App\Livewire\Admin\Requests\Show as AdminRequestShow;
use App\Livewire\Admin\Settings\Index as AdminSettings;
use App\Livewire\Admin\Settings\Show as AdminSettingsShow;
use App\Livewire\Admin\Sms\Index as AdminSms;
use App\Livewire\Admin\Supporters\Create as AdminSupporterCreate;
use App\Livewire\Admin\Supporters\Index as AdminSupporters;
use App\Livewire\Admin\Supporters\Show as AdminSupporterShow;
use App\Livewire\Admin\Tasks\Index as AdminTasks;
use App\Livewire\Admin\Tickets\Index as AdminTickets;
use App\Livewire\Admin\Users\Index as AdminUsers;
use App\Livewire\Donor\Auth\Login as DonorLogin;
use App\Livewire\Donor\Dashboard as DonorDashboard;
use App\Livewire\Donor\Fund as DonorFund;
use App\Livewire\Donor\Payments as DonorPayments;
use App\Livewire\Donor\People as DonorPeople;
use App\Livewire\Donor\Pledges as DonorPledges;
use App\Livewire\Donor\Profile as DonorProfile;
use App\Livewire\Donor\Tickets as DonorTickets;
use App\Livewire\Needy\Aids as NeedyAids;
use App\Livewire\Needy\Auth\Register as NeedyRegister;
use App\Livewire\Needy\Home as NeedyHome;
use App\Livewire\Needy\Profile as NeedyProfile;
use App\Livewire\Needy\Requests as NeedyRequests;
use App\Livewire\Needy\Tickets as NeedyTickets;
use App\Livewire\Site\About;
use App\Livewire\Site\CampaignShow;
use App\Livewire\Site\Campaigns;
use App\Livewire\Site\Cases;
use App\Livewire\Site\CaseShow;
use App\Livewire\Site\Finance;
use App\Livewire\Site\Groups;
use App\Livewire\Site\Home;
use App\Livewire\Site\PaymentResult;
use App\Livewire\Site\Terms;
use App\Http\Controllers\Auth\LogoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('site.home');
Route::get('/cases', Cases::class)->name('site.cases');
Route::get('/cases/{code}', CaseShow::class)->name('site.case');
Route::get('/groups', Groups::class)->name('site.groups');
Route::get('/campaigns', Campaigns::class)->name('site.campaigns');
Route::get('/campaigns/{slug}', CampaignShow::class)->name('site.campaign');
Route::get('/finance', Finance::class)->name('site.finance');
Route::get('/about', About::class)->name('site.about');
Route::get('/terms', Terms::class)->name('site.terms');
Route::get('/payment/result/{code}', PaymentResult::class)->name('site.payment.result');
Route::get('/request', NeedyRegister::class)->name('site.request');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', AdminLogin::class)->name('login');
    Route::get('/forgot', AdminForgot::class)->name('forgot');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', AdminDashboard::class)->name('dashboard');
        Route::get('/mytasks', AdminMyTasks::class)->name('mytasks');
        Route::get('/intake', AdminIntake::class)->name('intake');
        Route::get('/intake/{id}', AdminIntakeShow::class)->name('intake.show');
        Route::get('/needies', AdminNeedies::class)->name('needies');
        Route::get('/needies/create', AdminNeedyCreate::class)->name('needies.create');
        Route::get('/needies/{id}', AdminNeedyShow::class)->name('needies.show');
        Route::get('/requests/{id}', AdminRequestShow::class)->name('requests.show');
        Route::get('/requests/{id}/report', AdminRequestReport::class)->name('requests.report');
        Route::get('/queue', AdminQueue::class)->name('queue');
        Route::get('/reassign', AdminReassign::class)->name('reassign');
        Route::get('/orphans', AdminOrphans::class)->name('orphans');
        Route::get('/donors', AdminDonors::class)->name('donors');
        Route::get('/donors/{id}', AdminDonorShow::class)->name('donors.show');
        Route::get('/supporters', AdminSupporters::class)->name('supporters');
        Route::get('/supporters/create', AdminSupporterCreate::class)->name('supporters.create');
        Route::get('/supporters/{id}', AdminSupporterShow::class)->name('supporters.show');
        Route::get('/overdue', AdminOverdue::class)->name('overdue');
        Route::get('/payments', AdminPayments::class)->name('payments');
        Route::get('/campaigns', AdminCampaigns::class)->name('campaigns');
        Route::get('/campaigns/create', AdminCampaignCreate::class)->name('campaigns.create');
        Route::get('/campaigns/{id}', AdminCampaignShow::class)->name('campaigns.show');
        Route::get('/broadcast', AdminBroadcast::class)->name('broadcast');
        Route::get('/broadcast/{id}', AdminBroadcastShow::class)->name('broadcast.show');
        Route::get('/fund', AdminFund::class)->name('fund');
        Route::get('/reports', AdminReports::class)->name('reports');
        Route::get('/tickets', AdminTickets::class)->name('tickets');
        Route::get('/news', AdminNews::class)->name('news');
        Route::get('/users', AdminUsers::class)->name('users');
        Route::get('/tasks', AdminTasks::class)->name('tasks');
        Route::get('/sms', AdminSms::class)->name('sms');
        Route::get('/logs', AdminLogs::class)->name('logs');
        Route::get('/settings', AdminSettings::class)->name('settings');
        Route::get('/settings/{key}', AdminSettingsShow::class)->name('settings.show');
        Route::get('/me', AdminMe::class)->name('me');
        Route::get('/notifs', AdminNotifs::class)->name('notifs');
    });
});

Route::prefix('donor')->name('donor.')->group(function () {
    Route::get('/login', DonorLogin::class)->name('login');
    Route::middleware('auth:donor')->group(function () {
        Route::get('/', DonorDashboard::class)->name('dashboard');
        Route::get('/pledges', DonorPledges::class)->name('pledges');
        Route::get('/people', DonorPeople::class)->name('people');
        Route::get('/payments', DonorPayments::class)->name('payments');
        Route::get('/fund', DonorFund::class)->name('fund');
        Route::get('/tickets', DonorTickets::class)->name('tickets');
        Route::get('/profile', DonorProfile::class)->name('profile');
    });
});

Route::prefix('needy')->name('needy.')->group(function () {
    Route::middleware('auth:needy')->group(function () {
        Route::get('/', NeedyHome::class)->name('home');
        Route::get('/requests', NeedyRequests::class)->name('requests');
        Route::get('/aids', NeedyAids::class)->name('aids');
        Route::get('/tickets', NeedyTickets::class)->name('tickets');
        Route::get('/profile', NeedyProfile::class)->name('profile');
    });
});

Route::post('/admin/logout', [LogoutController::class, 'admin'])->name('admin.logout');
Route::post('/donor/logout', [LogoutController::class, 'donor'])->name('donor.logout');
Route::post('/needy/logout', [LogoutController::class, 'needy'])->name('needy.logout');
