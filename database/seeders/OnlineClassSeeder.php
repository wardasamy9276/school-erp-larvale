<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OnlineClass;
use Carbon\Carbon;

class OnlineClassSeeder extends Seeder
{
    public function run(): void
    {
        $classes = [

            [
                'course_id' => 1,
                'title_ar' => 'المحاضرة الأولى: مقدمة في البرمجة',
                'title_en' => 'Lecture 1: Introduction to Programming',
                'description_ar' => 'محاضرة تجريبية لاختبار نظام المحاضرات المباشرة.',
                'description_en' => 'Test live lecture for the LMS.',
                'teacher_name' => 'أ. أحمد محمود',
                'meeting_url' => 'https://meet.google.com/test-lms-demo',
                'start_time' => Carbon::now(),
                'end_time' => Carbon::now()->addHour(),
                'status' => 'live',
            ],

            [
                'course_id' => 2,
                'title_ar' => 'محاضرة الرياضيات - الصف الثالث الثانوي',
                'title_en' => 'Mathematics - Grade 12',
                'description_ar' => 'شرح التفاضل والتكامل وحل أسئلة الثانوية العامة.',
                'description_en' => 'Calculus explanation and solving high school exam questions.',
                'teacher_name' => 'أحمد محمد',
                'meeting_url' => 'https://meet.google.com/abc-defg-hij',
                'start_time' => Carbon::now()->addMinutes(15),
                'end_time' => Carbon::now()->addHour(),
                'status' => 'upcoming',
            ],

            [
                'course_id' => 3,
                'title_ar' => 'محاضرة الفيزياء - الصف الثاني الثانوي',
                'title_en' => 'Physics - Grade 11',
                'description_ar' => 'شرح قوانين الحركة والطاقة مع تدريبات عملية.',
                'description_en' => 'Motion and energy laws with practical exercises.',
                'teacher_name' => 'محمد علي',
                'meeting_url' => 'https://meet.google.com/def-ghij-klm',
                'start_time' => Carbon::now()->addHour(),
                'end_time' => Carbon::now()->addHours(2),
                'status' => 'upcoming',
            ],

            [
                'course_id' => 4,
                'title_ar' => 'محاضرة اللغة الإنجليزية - الصف الأول الثانوي',
                'title_en' => 'English - Grade 10',
                'description_ar' => 'شرح القواعد والمفردات وحل تدريبات اللغة الإنجليزية.',
                'description_en' => 'Grammar, vocabulary and English exercises.',
                'teacher_name' => 'سارة علي',
                'meeting_url' => 'https://meet.google.com/ghi-jklm-nop',
                'start_time' => Carbon::now()->subMinutes(10),
                'end_time' => Carbon::now()->addMinutes(50),
                'status' => 'live',
            ],

            [
                'course_id' => 5,
                'title_ar' => 'محاضرة العلوم - الصف الثالث الإعدادي',
                'title_en' => 'Science - Grade 9',
                'description_ar' => 'شرح منهج العلوم للمرحلة الإعدادية ومراجعة الدروس.',
                'description_en' => 'Science lessons and revision for preparatory stage.',
                'teacher_name' => 'خالد حسن',
                'meeting_url' => 'https://meet.google.com/jkl-mnop-qrs',
                'start_time' => Carbon::now()->addMinutes(30),
                'end_time' => Carbon::now()->addHours(2),
                'status' => 'upcoming',
            ],

            [
                'course_id' => 6,
                'title_ar' => 'محاضرة اللغة العربية - الصف الثاني الإعدادي',
                'title_en' => 'Arabic Language - Grade 8',
                'description_ar' => 'شرح النحو والقراءة والتعبير.',
                'description_en' => 'Grammar, reading and writing skills.',
                'teacher_name' => 'منى إبراهيم',
                'meeting_url' => 'https://meet.google.com/mno-pqrs-tuv',
                'start_time' => Carbon::now()->subHour(),
                'end_time' => Carbon::now()->addMinutes(30),
                'status' => 'live',
            ],

            [
                'course_id' => 7,
                'title_ar' => 'محاضرة الرياضيات - الصف السادس الابتدائي',
                'title_en' => 'Mathematics - Grade 6',
                'description_ar' => 'شرح الكسور والهندسة وحل التمارين.',
                'description_en' => 'Fractions, geometry and exercises.',
                'teacher_name' => 'أحمد السيد',
                'meeting_url' => 'https://meet.google.com/pqr-stuv-wxy',
                'start_time' => Carbon::now()->addHours(3),
                'end_time' => Carbon::now()->addHours(4),
                'status' => 'upcoming',
            ],
        ];

        foreach ($classes as $class) {
            OnlineClass::create($class);
        }
    }
}

