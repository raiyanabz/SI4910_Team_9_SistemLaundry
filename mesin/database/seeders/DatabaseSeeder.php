<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $adminEmail = env('SEED_ADMIN_EMAIL') ?: 'admin@laundry.test';
        $adminPassword = env('SEED_ADMIN_PASSWORD') ?: 'admin123';
        $adminName = env('SEED_ADMIN_NAME') ?: 'Admin Mesin';

        $userEmail = env('SEED_USER_EMAIL') ?: 'user@laundry.test';
        $userPassword = env('SEED_USER_PASSWORD') ?: 'user123';
        $userName = env('SEED_USER_NAME') ?: 'User Biasa';

        $admin = User::query()->firstOrNew([
            'email' => $adminEmail,
        ]);
        $admin->fill([
            'name' => $adminName,
            'password' => Hash::make($adminPassword),
        ]);
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at ??= now();
        $admin->save();

        $user = User::query()->firstOrNew([
            'email' => $userEmail,
        ]);
        $user->fill([
            'name' => $userName,
            'password' => Hash::make($userPassword),
        ]);
        $user->role = User::ROLE_USER;
        $user->email_verified_at ??= now();
        $user->save();

        $this->call(MesinSeeder::class);
    }
}
