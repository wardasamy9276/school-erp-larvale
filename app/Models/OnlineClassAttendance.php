<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OnlineClass;
use Carbon\Carbon;

class OnlineClassSeeder extends Seeder
{
    public function run(): void
    {
        OnlineClass::truncate();


        OnlineClass::create([

            "title_ar" => "محاضرة الرياضيات - الجبر",
            "title_en" => "Mathematics Lecture - Algebra",

            "description_ar" =>
            "شرح درس الجبر وحل الأمثلة مع الطلاب مباشرة.",

            "description_en" =>
            "Live explanation of Algebra lessons with students.",


            "teacher_name" => "أحمد محمد",


            "meeting_url" =>
            "https://meet.google.com/example",


            "start_time" =>
            Carbon::now()->addMinutes(5),


            "end_time" =>
            Carbon::now()->addHour(),


            "status" => "upcoming"

        ]);



        OnlineClass::create([

            "title_ar" => "محاضرة العلوم",
            "title_en" => "Science Lecture",

            "description_ar" =>
            "شرح درس الطاقة والتجارب العلمية.",

            "description_en" =>
            "Energy lesson and experiments.",


            "teacher_name" => "سارة علي",


            "meeting_url" =>
            "https://meet.google.com/example2",


            "start_time" =>
            Carbon::now()->subMinutes(20),


            "end_time" =>
            Carbon::now()->addMinutes(40),


            "status" => "live"

        ]);
    }
}