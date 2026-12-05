<?php

namespace App\Providers;

use App\Models\Broadcast;
use App\Models\Campaign;
use App\Models\CaseRequest;
use App\Models\Donor;
use App\Models\FundEntry;
use App\Models\Needy;
use App\Models\Payout;
use App\Models\Pledge;
use App\Models\Post;
use App\Models\RequestDoc;
use App\Models\Support;
use App\Models\Supporter;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use App\View\Composers\AdminLayoutComposer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.admin', AdminLayoutComposer::class);

        Relation::enforceMorphMap([
            'needy' => Needy::class,
            'request' => CaseRequest::class,
            'doc' => RequestDoc::class,
            'support' => Support::class,
            'donor' => Donor::class,
            'supporter' => Supporter::class,
            'campaign' => Campaign::class,
            'broadcast' => Broadcast::class,
            'transaction' => Transaction::class,
            'pledge' => Pledge::class,
            'ticket' => Ticket::class,
            'user' => User::class,
            'post' => Post::class,
            'fund_entry' => FundEntry::class,
            'payout' => Payout::class,
        ]);

        Model::preventLazyLoading(! app()->isProduction());
    }
}
