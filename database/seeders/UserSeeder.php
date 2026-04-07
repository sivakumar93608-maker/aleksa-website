<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@aleksa.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );

        // Create demo user
        User::firstOrCreate(
            ['email' => 'user@aleksa.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password123'),
                'is_admin' => false,
            ]
        );
    }
}
