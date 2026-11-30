<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the admin account from ADMIN_EMAIL / ADMIN_PASSWORD in .env.
     * An existing account keeps its current password (so password changes made
     * in the admin panel are never reset).
     */
    public function run(): void
    {
        $email = strtolower(trim((string) config('admin.email')));
        $password = (string) config('admin.password');

        if ($email === '') {
            return;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            if (! $user->is_admin) {
                $user->forceFill(['is_admin' => true])->save();
            }

            return;
        }

        if ($password === '') {
            $this->command?->warn('  Admin user not created: set ADMIN_PASSWORD in .env, then run php artisan migrate again.');

            return;
        }

        User::create([
            'name' => config('admin.name'),
            'email' => $email,
            'password' => $password, // hashed automatically by the User model
            'is_admin' => true,
        ]);
    }
}
