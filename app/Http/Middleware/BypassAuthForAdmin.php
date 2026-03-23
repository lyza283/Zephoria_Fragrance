<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class BypassAuthForAdmin
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->email === 'Admin@gmail.com') {
            // Bypass further auth checks for this admin
            return $next($request);
        }
        // Otherwise, proceed with normal authentication
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        return $next($request);
    }
}
