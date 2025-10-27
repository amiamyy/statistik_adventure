<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin BPS',
            'email' => 'admin@statistik.go.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'avatar' => 'default-avatar.png',
            'total_xp' => 0,
            'total_score' => 0,
        ]);

        // Regular User for Testing
        User::create([
            'name' => 'John Doe',
            'email' => 'user@example.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'avatar' => 'default-avatar.png',
            'total_xp' => 50,
            'total_score' => 100,
        ]);

        // Additional Test Users
        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'total_xp' => 150,
            'total_score' => 350,
        ]);

        User::create([
            'name' => 'Bob Wilson',
            'email' => 'bob@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'total_xp' => 300,
            'total_score' => 750,
        ]);
    }
}
