<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sneakpeak.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);

        // Catalogue Manager
        User::create([
            'name' => 'Catalogue Manager',
            'email' => 'catalogue@sneakpeak.com',
            'password' => Hash::make('password'),
            'role' => 'catalogue_manager',
            'email_verified_at' => now(),
        ]);

        // Operations
        User::create([
            'name' => 'Operations Manager',
            'email' => 'ops@sneakpeak.com',
            'password' => Hash::make('password'),
            'role' => 'ops',
            'email_verified_at' => now(),
        ]);

        // Test Customer
        User::create([
            'name' => 'John Doe',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'email_verified_at' => now(),
            'loyalty_points' => 500,
        ]);
    }
}
