<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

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
        // For quick testing: create a known demo account in local environment.
        // This ensures you can "direct login" without extra setup commands.
        if ($this->app->environment('local')) {
            $email = 'test@example.com';

            if (Schema::hasTable('users') && !User::query()->where('email', $email)->exists()) {
                User::query()->create([
                    'name' => 'Test User',
                    'email' => $email,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ]);
            }
        }
    }
}
