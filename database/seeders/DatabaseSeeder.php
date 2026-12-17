<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Akun demo lokal (README). updateOrCreate supaya db:seed aman dijalankan ulang.
        User::updateOrCreate(
            ['email' => 'admin@sikal.test'],
            ['name' => 'Admin QC', 'password' => 'password', 'email_verified_at' => now()],
        );
    }
}
