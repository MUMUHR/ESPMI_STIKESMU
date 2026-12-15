<?php

namespace App\Providers;

use App\Services\PeriodContext;
use Illuminate\Support\Facades\Auth;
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
        View::composer('layouts.app', function ($view) {
            if (Auth::check()) {
                $view->with([
                    'currentPeriod' => PeriodContext::current(),
                    'allPeriods' => PeriodContext::all(),
                ]);
            }
        });
    }
}
