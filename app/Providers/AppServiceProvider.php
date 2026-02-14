<?php

namespace App\Providers;

use App\Interfaces\SMSinterface;
use App\Services\SMSServiceContainer;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->bind(SMSinterface::class , SMSServiceContainer::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        VerifyEmail::toMailUsing(function($notifiable , $url){
            return (new MailMessage)->subject('verify your email first')
            ->view('Emails.WelcomeMail' , compact('url'));
        });
    }
}
