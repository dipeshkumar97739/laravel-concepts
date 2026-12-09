<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\PostModel;
use App\Policies\PostPolicy;
use App\Contracts\PaymentInterface;
use App\Services\StripePaymentService;
use App\Observers\UserObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            PaymentInterface::class,
            StripePaymentService::class //or PaypalPaymentService::class (What if you want to switch Stripe to PayPal?)
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('access-dashboard', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::policy(PostModel::class, PostPolicy::class);

        User::observe(UserObserver::class);

        // for custum use 
        // Event::listen(
        //     UserRegistered::class,
        //     CreateUserActivity::class
        // );
    }
}
