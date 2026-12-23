<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('auth.seeded_accounts.admin_password');
        $userPassword = config('auth.seeded_accounts.user_password');
        if (! is_string($adminPassword) || trim($adminPassword) === '' || ! is_string($userPassword) || trim($userPassword) === '') {
            throw new RuntimeException('Set FASHION_ADMIN_PASSWORD and FASHION_USER_PASSWORD before seeding user accounts.');
        }

        User::updateOrCreate(
            ['email' => 'admin@fashion.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'status' => 'active',
            ],
        );

        User::updateOrCreate(
            ['email' => 'user@fashion.com'],
            [
                'name' => 'Customer User',
                'password' => Hash::make($userPassword),
                'role' => 'user',
                'status' => 'active',
            ],
        );
    }
}
