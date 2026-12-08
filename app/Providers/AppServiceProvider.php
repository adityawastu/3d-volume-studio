<?php

namespace App\Providers;

use App\StudioLogo;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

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
        ViewFacade::composer(
            ['layouts.dashboard', 'layouts.auth', 'auth.login', 'settings.studio-logo'],
            fn (View $view) => $view->with('studioLogoUrl', once(fn () => StudioLogo::url())),
        );
    }
}
