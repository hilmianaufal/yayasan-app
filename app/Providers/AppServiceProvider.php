<?php

namespace App\Providers;

use App\Models\Institution;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\View;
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
            View::composer('*', function ($view) {
                $websiteSetting = WebsiteSetting::first();

                $view->with('websiteSetting', $websiteSetting);
            });

                        View::composer('*', function ($view) {
                $websiteSetting = WebsiteSetting::first();

                $navbarInstitutions = Institution::where('is_active', true)
                    ->orderBy('name')
                    ->get();

                $view->with([
                    'websiteSetting' => $websiteSetting,
                    'navbarInstitutions' => $navbarInstitutions,
                ]);
            });
        }

}
