<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'John',
                'lastname' => 'Doe',
                'email' => 'admin@example.com',
                'phone' => '+93 78 123 4567',
                'password' => Hash::make('password'),
                'date_of_birth' => '1990-01-15',
                'address' => '123 Main Street',
                'city' => 'Kabul',
                'country' => 'Afghanistan',
                'postal_code' => '1001',
                'designation' => 'System Administrator',
                'department' => 'IT Department',
                'bio' => 'Experienced system administrator with over 8 years of experience in managing enterprise systems and databases.',
                'facebook' => 'https://facebook.com/johndoe',
                'twitter' => 'https://twitter.com/johndoe',
                'instagram' => 'https://instagram.com/johndoe',
                'linkedin' => 'https://linkedin.com/in/johndoe',
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Staff User
        User::updateOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Jane',
                'lastname' => 'Smith',
                'email' => 'staff@example.com',
                'phone' => '+93 79 876 5432',
                'password' => Hash::make('password'),
                'date_of_birth' => '1995-06-22',
                'address' => '456 Park Avenue',
                'city' => 'Herat',
                'country' => 'Afghanistan',
                'postal_code' => '3001',
                'designation' => 'Procurement Officer',
                'department' => 'Procurement Department',
                'bio' => 'Dedicated procurement specialist focused on transparent and efficient procurement processes.',
                'facebook' => 'https://facebook.com/janesmith',
                'linkedin' => 'https://linkedin.com/in/janesmith',
                'role' => 'staff',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Regular User
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Michael',
                'lastname' => 'Brown',
                'email' => 'user@example.com',
                'phone' => '+93 77 555 1234',
                'password' => Hash::make('password'),
                'date_of_birth' => '1988-11-10',
                'address' => '789 Oak Road',
                'city' => 'Kandahar',
                'country' => 'Afghanistan',
                'postal_code' => '4001',
                'designation' => 'Vendor Manager',
                'department' => 'Operations',
                'bio' => 'Vendor relationship manager with expertise in supply chain management.',
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create additional random users for testing
        \App\Models\User::factory(10)->create();
    }
}