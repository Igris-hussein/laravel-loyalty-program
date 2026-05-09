<?php

namespace App\Providers;

use App\Models\Tier;
use App\Models\Transaction;
use App\Observers\TierObserver;
use App\Observers\TransactionObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Transaction::observe(TransactionObserver::class);
        Tier::observe(TierObserver::class);
    }
}
