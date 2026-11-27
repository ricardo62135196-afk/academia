<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-professors', fn (User $user): bool => $user->role === 'admin');
        Gate::define(
            'create-classes',
            fn (User $user): bool => $user->role === 'professor'
                && $user->professor()->where('ativo', true)->exists()
        );
        Gate::define('enroll-classes', fn (User $user): bool => $user->role === 'aluno');
    }
}
