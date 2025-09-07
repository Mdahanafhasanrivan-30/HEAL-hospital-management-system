<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@healandsmile.com',
            'password' => Hash::make('Admin@123'),
            'user_type' => 'admin',
            'age' => 35,
            'contact_no' => '+1-555-000-0001',
            'gender' => 'male',
            'birth_date' => '1989-01-01',
            'email_verified_at' => now(),
        ]);

        // Create sample doctor
        User::create([
            'name' => 'Dr. Sarah Johnson',
            'email' => 'doctor@healandsmile.com',
            'password' => Hash::make('Doctor@123'),
            'user_type' => 'doctor',
            'age' => 42,
            'contact_no' => '+1-555-000-0002',
            'gender' => 'female',
            'birth_date' => '1982-05-15',
            'email_verified_at' => now(),
        ]);

        // Create sample patient
        User::create([
            'name' => 'John Doe',
            'email' => 'patient@healandsmile.com',
            'password' => Hash::make('Patient@123'),
            'user_type' => 'patient',
            'age' => 28,
            'contact_no' => '+1-555-000-0003',
            'gender' => 'male',
            'birth_date' => '1996-09-20',
            'email_verified_at' => now(),
        ]);

        // Create sample nurse
        User::create([
            'name' => 'Maria Garcia',
            'email' => 'nurse@healandsmile.com',
            'password' => Hash::make('Nurse@123'),
            'user_type' => 'nurse',
            'age' => 30,
            'contact_no' => '+1-555-000-0004',
            'gender' => 'female',
            'birth_date' => '1994-12-03',
            'email_verified_at' => now(),
        ]);

        // Create sample staff
        User::create([
            'name' => 'Michael Chen',
            'email' => 'staff@healandsmile.com',
            'password' => Hash::make('Staff@123'),
            'user_type' => 'staff',
            'age' => 26,
            'contact_no' => '+1-555-000-0005',
            'gender' => 'male',
            'birth_date' => '1998-03-12',
            'email_verified_at' => now(),
        ]);
    }
}
