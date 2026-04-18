<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin user
        User::create([
            'name' => 'System Administrator',
            'username' => 'admin',
            'email' => 'admin@ebigkasmo.gov.ph',
            'password' => Hash::make('admin123'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        // Create additional admin for Police Captain
        User::create([
            'name' => 'Police Captain',
            'username' => 'captain',
            'email' => 'captain@iriga.gov.ph',
            'password' => Hash::make('captain123'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    }
}
