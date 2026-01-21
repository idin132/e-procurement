<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Panitia
        User::create([
            'name' => 'Admin Panitia E-Proc',
            'email' => 'panitia@test.com',
            'password' => Hash::make('password123'), // Password di-hash demi keamanan
            'role' => 'panitia',
        ]);

        // Membuat akun Vendor
        User::create([
            'name' => 'PT Maju Jaya (Vendor)',
            'email' => 'vendor@test.com',
            'password' => Hash::make('password123'),
            'role' => 'vendor',
        ]);
    }
}
