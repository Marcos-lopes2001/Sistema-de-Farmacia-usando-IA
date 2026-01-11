<?php

namespace App\Actions\Fortify;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Fortify\Contracts\LoginResponse;

class AuthenticateUser
{
    public function authenticate(array $credentials)
    {
        // Se já existir um usuário logado, encerra sessão
        if (Auth::check()) {
            $userId = Auth::id();
            Auth::logout();

            // Remove sessões antigas do banco
            if (config('session.driver') === 'database' && $userId) {
                DB::table('sessions')->where('user_id', $userId)->delete();
            }

            session()->invalidate();
            session()->regenerateToken();
        }

        // Autentica o usuário
        return Auth::attempt($credentials);
    }
}
