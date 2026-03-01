<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@egitimportalim.com'],
            [
                'name' => 'Admin',
                'email' => 'admin@egitimportalim.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create a sample student user
        User::firstOrCreate(
            ['email' => 'student@egitimportalim.com'],
            [
                'name' => 'Örnek Öğrenci',
                'email' => 'student@egitimportalim.com',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $this->command->info('Admin and sample student users created.');
        $this->command->line('  Admin: admin@egitimportalim.com / password');
        $this->command->line('  Student: student@egitimportalim.com / password');
    }
}
