<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Bon;
use App\Observers\BonObserver;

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
        Schema::defaultStringLength(191);

        // Register Bon observer for realtime risk checks
        try {
            Bon::observe(BonObserver::class);
        } catch (\Throwable $e) {
            // ignore if model/table not available during some artisan commands
        }

        //compose all the views....
        view()->composer('*', function ($view) {

            if(!empty(session()->get('currentPermissions')))
            {
                $currentPermissions = session()->get('currentPermissions') ;
            }else{
                $currentPermissions = [];
            }
            $view->with('currentPermissions', $currentPermissions);

        });
    }
}
