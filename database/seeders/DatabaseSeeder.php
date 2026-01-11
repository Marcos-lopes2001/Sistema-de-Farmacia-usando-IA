<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ADMIN
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@farmacia.test',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        // VENDEDOR
        User::create([
            'name' => 'Vendedor',
            'email' => 'vendedor@farmacia.test',
            'password' => Hash::make('123456'),
            'role' => 'vendedor',
        ]);
    }
}
