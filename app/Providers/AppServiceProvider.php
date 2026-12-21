<?php

namespace App\Providers;

use App\Models\Customer;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();   // Bootstrap style pagination links

        // A separate login guard for customers (admins use the default "web" guard)
        config([
            'auth.guards.customer'     => ['driver' => 'session', 'provider' => 'customers'],
            'auth.providers.customers' => ['driver' => 'eloquent', 'model' => Customer::class],
            'auth.passwords.customers' => ['provider' => 'customers', 'table' => 'password_reset_tokens', 'expire' => 60, 'throttle' => 60],
        ]);
    }
}
