<?php

namespace App\Actions\Fortify;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomLoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $userId = $request->user()->id;

        // Limpa sessões antigas do usuário no DB (exceto a atual)
        if (config('session.driver') === 'database' && $userId) {
            DB::table('sessions')
                ->where('user_id', $userId)
                ->where('id', '!=', session()->getId())
                ->delete();
        }

        // Redireciona conforme role
        return redirect()->intended(match (Auth::user()->role) {
            'admin' => route('admin.dashboard'),
            'vendedor' => route('vendedor.dashboard'),
            default => route('dashboard'),
        });
    }
}
