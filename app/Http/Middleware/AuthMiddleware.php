<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // کاربر وارد نشده باشد
        if (!Auth::check()) {

            // اجازه دسترسی به صفحات ورود و ثبت‌نام
            if (Route::is('login') || Route::is('signup')) {
                return $next($request);
            }

            // سایر صفحات نیازمند ورود
            return to_route('login');
        }

        // کاربر وارد شده باشد
        if (Route::is('login') || Route::is('signup')) {
            return to_route('user.profile');
        }

        return $next($request);
    }
}