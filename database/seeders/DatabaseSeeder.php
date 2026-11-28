<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat akun Admin default untuk kamu login nanti
        User::factory()->create([
            'name' => 'Admin Kevin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'), // passwordnya: password
            'role' => 'admin',
        ]);
    }
}