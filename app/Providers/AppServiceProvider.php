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
        // Gate::define('access' , function(User $user , $role){
        //     return $user->hasRoles([$role]);
        // });
        Gate::define('access',function(User $user ,$permision){
            return $user->hasAccess([$permision]);
        });
    }
}
