<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();
                return match ($user->role) {
                    'admin' => redirect()->route('admin.dashboard'),
                    'vendedor' => redirect()->route('vendedor.dashboard'),
                    default => redirect()->route('dashboard'),
                };
            }
        }

        return $next($request);
    }
}
