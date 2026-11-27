<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PortfolioSeeder::class);

        // Akun admin hanya dibuat kalau ADMIN_EMAIL dan ADMIN_PASSWORD diisi di .env
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if ($email && $password) {
            User::firstOrCreate(
                ['email' => $email],
                ['name' => env('ADMIN_NAME', 'Admin'), 'password' => $password],
            );
        }
    }
}
