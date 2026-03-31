<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Buku-ku',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123.blog'),
            'role' => 'admin',
        ]);

        // User
        User::create([
            'name' => 'User Demo',
            'email' => 'user@gmail.com',
            'password' => Hash::make('123.blog'),
            'role' => 'user',
        ]);
    }
}
