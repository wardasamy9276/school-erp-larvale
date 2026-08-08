<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WhyChooseUs;

class WhyChooseUsSeeder extends Seeder
{
    public function run(): void
    {
        WhyChooseUs::insert([

            [
                'title_ar' => 'تعليم حديث',
                'title_en' => 'Modern Education',
                'description_ar' => 'نستخدم أحدث الأساليب التعليمية والتقنيات الذكية',
                'description_en' => 'We use the latest teaching methods and smart technologies.',
                'icon' => 'graduation-cap',
            ],

            [
                'title_ar' => 'كادر تعليمي متميز',
                'title_en' => 'Qualified Teachers',
                'description_ar' => 'معلمون ذوو خبرة عالية وكفاءة',
                'description_en' => 'Highly experienced and qualified teachers.',
                'icon' => 'users',
            ],

            [
                'title_ar' => 'متابعة مستمرة',
                'title_en' => 'Continuous Follow-up',
                'description_ar' => 'تواصل دائم مع أولياء الأمور',
                'description_en' => 'Constant communication with parents.',
                'icon' => 'message-circle',
            ],

            [
                'title_ar' => 'بيئة آمنة',
                'title_en' => 'Safe Environment',
                'description_ar' => 'نحرص على توفير بيئة تعليمية آمنة ومحفزة',
                'description_en' => 'We provide a safe and motivating learning environment.',
                'icon' => 'shield-check',
            ],

            [
                'title_ar' => 'أنشطة متنوعة',
                'title_en' => 'Various Activities',
                'description_ar' => 'أنشطة رياضية وثقافية لتنمية شخصية الطالب',
                'description_en' => 'Sports and cultural activities to develop students’ personalities.',
                'icon' => 'trophy',
            ],

            [
                'title_ar' => 'نظام إداري ذكي',
                'title_en' => 'Smart Management System',
                'description_ar' => 'إدارة مدرسية إلكترونية متكاملة',
                'description_en' => 'A fully integrated electronic school management system.',
                'icon' => 'monitor-smartphone',
            ],

        ]);
    }
}