<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'active',
    ];

    // Se quiser, pode definir tipos de dados para active
    protected $casts = [
        'active' => 'boolean',
    ];
}
