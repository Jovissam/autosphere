<?php

namespace App\Providers;

use App\Mail\WelcomeToAutoSphere;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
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
        Event::listen(function (Registered $event): void {
            Mail::to($event->user->email)->send(new WelcomeToAutoSphere($event->user));
        });
    }
}
