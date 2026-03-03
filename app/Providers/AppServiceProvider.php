<?php

namespace App\Providers;

use App\Interfaces\PostInterface;
use App\Interfaces\SMSinterface;
use App\Interfaces\userRepositoryinterface;
use App\Repositories\postRepository;
use App\Repositories\userRepository;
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
        $this->app->bind(userRepositoryinterface::class , userRepository::class);
        $this->app->bind(PostInterface::class , postRepository::class);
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
