<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        School::create([
            'name' => 'مدرسة المستقبل',
            'email' => 'future@gmail.com',
            'phone' => '01012345678',
            'address' => 'القاهرة',
        ]);

        School::create([
            'name' => 'مدرسة النور',
            'email' => 'alnoor@gmail.com',
            'phone' => '01112345678',
            'address' => 'الجيزة',
        ]);

        School::create([
            'name' => 'مدرسة الأمل',
            'email' => 'alamal@gmail.com',
            'phone' => '01212345678',
            'address' => 'الإسكندرية',
        ]);

        School::create([
            'name' => 'مدرسة السلام',
            'email' => 'salam@gmail.com',
            'phone' => '01022222222',
            'address' => 'القليوبية',
        ]);

        School::create([
            'name' => 'مدرسة المعرفة',
            'email' => 'maarefa@gmail.com',
            'phone' => '01133333333',
            'address' => 'المنصورة',
        ]);

        School::create([
            'name' => 'مدرسة النجاح',
            'email' => 'najah@gmail.com',
            'phone' => '01244444444',
            'address' => 'طنطا',
        ]);

        School::create([
            'name' => 'مدرسة الإبداع',
            'email' => 'ebdaa@gmail.com',
            'phone' => '01055555555',
            'address' => 'بورسعيد',
        ]);

        School::create([
            'name' => 'مدرسة التميز',
            'email' => 'tamayoz@gmail.com',
            'phone' => '01166666666',
            'address' => 'السويس',
        ]);

        School::create([
            'name' => 'مدرسة الرواد',
            'email' => 'rowad@gmail.com',
            'phone' => '01277777777',
            'address' => 'أسيوط',
        ]);

        School::create([
            'name' => 'مدرسة القمة',
            'email' => 'qema@gmail.com',
            'phone' => '01088888888',
            'address' => 'الأقصر',
        ]);
    }
}