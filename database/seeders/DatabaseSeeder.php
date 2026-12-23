<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([CategorySeeder::class, ProductSeeder::class, UserSeeder::class]);

        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        if (blank($email) && blank($password)) {
            return;
        }
        if (blank($email) || blank($password) || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            throw new RuntimeException('Set a valid ADMIN_EMAIL and an ADMIN_PASSWORD with at least 12 characters.');
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => env('ADMIN_NAME', 'Store Administrator'), 'password' => Hash::make($password), 'role' => 'admin', 'status' => 'active'],
        );
    }
}
