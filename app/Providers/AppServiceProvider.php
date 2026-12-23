<?php

namespace App\Providers;

use App\Models\Appointment;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use App\Services\EmailService;
use App\Services\DoctorNotificationService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(EmailService::class, function ($app) {
            return new EmailService();
        });

        $this->app->singleton(DoctorNotificationService::class, function ($app) {
            return new DoctorNotificationService($app->make(EmailService::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $appUrl = config('app.url');
        if ($this->app->environment('production') && is_string($appUrl) && str_starts_with($appUrl, 'https://')) {
            URL::forceScheme('https');
        }

        View::composer(['home', 'gallery', 'ourteam'], function ($view) {
            $view->with('happyPatientsCount', Appointment::happyPatientsCount());
        });
    }
}
