<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Catatan: `php artisan db:seed` membutuhkan env SEED_SUPERADMIN_PASSWORD,
     * SEED_ADMIN_PASSWORD, dan SEED_CUSTOMER_PASSWORD (lihat .env.example),
     * karena InitialDataSeeder tidak lagi memakai password hardcode.
     */
    public function run(): void
    {
        $this->call([
            InitialDataSeeder::class,
            SuperadminSeeder::class,
        ]);
    }
}
