<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('manage-students', fn (User $user) => $user->hasRole('admin'));

        Gate::define('manage-academics', fn (User $user) => $user->hasRole('admin', 'teacher'));

        Gate::define('view-own-records', fn (User $user) => $user->hasRole('student'));
    }
}