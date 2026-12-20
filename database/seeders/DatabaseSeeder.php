<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// Jangan tambahkan WithoutModelEvents: jatuh_tempo diisi oleh event saving AlatUkur (ADR-004).
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo lokal (README). updateOrCreate supaya db:seed aman dijalankan ulang.
        User::updateOrCreate(
            ['email' => 'admin@sikal.test'],
            ['name' => 'Admin QC', 'password' => 'password', 'email_verified_at' => now()],
        );

        $this->call(AlatUkurSeeder::class);
    }
}
