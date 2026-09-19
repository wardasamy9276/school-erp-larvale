<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. حساب الإدارة (Admin)
        User::updateOrCreate(
            ['email' => 'admin@smartschools.edu.eg'],
            [
                'name' => 'إدارة المجمع الرئيسي',
                'password' => Hash::make('Admin@123456'),
                'user_type' => 'admin',
            ]
        );

        // 2. حساب المعلم (Teacher)
        User::updateOrCreate(
            ['email' => 'teacher@smartschools.edu.eg'],
            [
                'name' => 'أستاذ أحمد محمد',
                'password' => Hash::make('Teacher@123456'),
                'user_type' => 'teacher',
            ]
        );

        // 3. حساب الطالب (Student)
        User::updateOrCreate(
            ['email' => 'student@smartschools.edu.eg'],
            [
                'name' => 'يوسف محمد',
                'password' => Hash::make('Student@123456'),
                'user_type' => 'student',
            ]
        );
    }
}