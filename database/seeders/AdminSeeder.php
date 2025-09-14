<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@lms.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Ali Instructor',
            'email' => 'instructor@lms.com',
            'password' => Hash::make('password'),
            'role' => 'instructor',
        ]);

        User::create([
            'name' => 'AR Student',
            'email' => 'student@lms.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Create sample courses for admin approval
        \App\Models\Course::create([
            'title' => 'Laravel Fundamentals',
            'description' => 'Learn the basics of Laravel framework',
            'instructor_id' => 2, // John Instructor
            'price' => 99.99,
            'status' => 'pending',
        ]);

        \App\Models\Course::create([
            'title' => 'PHP Advanced Concepts',
            'description' => 'Master advanced PHP programming techniques',
            'instructor_id' => 2,
            'price' => 149.99,
            'status' => 'pending',
        ]);
    }
}
