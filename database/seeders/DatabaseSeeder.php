<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CompanySeeder::class);

        // Usuario admin: login con username "admin" o email "admin@example.com" / "admin@localhost", contraseña "0000"
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@example.com',
            'username' => 'admin',
            'role' => 'Administrador',
            'pin' => '0000',
            'password' => '0000',
        ]);
    }
}
