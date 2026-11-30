<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the admin account and the default website content.
     * Safe to run many times: content seeders only fill EMPTY tables, and the admin
     * seeder never changes an existing account's password.
     * Runs automatically after `php artisan migrate` (see AppServiceProvider).
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            JobSectorSeeder::class, // must run before CountrySeeder (countries link to sectors)
            CountrySeeder::class,
            ServiceSeeder::class,
        ]);
    }
}
