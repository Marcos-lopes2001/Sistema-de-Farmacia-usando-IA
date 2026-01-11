<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AutoLogoutOnLogin
{
    /**
     * Middleware que força logout ao acessar a página de login.
     */
    public function handle(Request $request, Closure $next)
    {
        // Verifica se estamos acessando a rota de login
        if ($request->routeIs('login') && Auth::check()) {

            $userId = Auth::id();

            // Logout Laravel
            Auth::logout();

            // Invalida sessão atual
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Limpa sessão do usuário no DB se estiver usando driver 'database'
            if (config('session.driver') === 'database' && $userId) {
                DB::table('sessions')->where('user_id', $userId)->delete();
            }
        }

        return $next($request);
    }
}
