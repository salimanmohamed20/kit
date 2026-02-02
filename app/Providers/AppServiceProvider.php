<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;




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
    Gate::before(fn(User $user, string $ability) => $user->role?->abilities->pluck('value')->contains($ability) || str($ability)->contains('*') ? true : null);
}

    
}
