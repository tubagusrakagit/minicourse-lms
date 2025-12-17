<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat akun Admin
        User::create([
            'name' => 'Admin Minicourse',
            'email' => 'admin@minicourse.com',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // Buat akun Student Contoh
        User::create([
            'name' => 'Student Satu',
            'email' => 'student@minicourse.com',
            'role' => 'student',
            'password' => Hash::make('password123'),
        ]);
    }
}