<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // adicionado para controle de acesso
        'active', //ativa ou destiva a conta
    ];

    /**
     * Campos que devem ser ocultos em arrays ou JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Campos que devem ser convertidos para tipos nativos.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Verifica se o usuário é administrador.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Verifica se o usuário é vendedor.
     */
    public function isVendedor(): bool
    {
        return $this->role === 'vendedor';
    }
}
