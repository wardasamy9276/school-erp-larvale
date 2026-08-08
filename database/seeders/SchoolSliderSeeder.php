<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolSlider;

class SchoolSliderSeeder extends Seeder
{
    public function run(): void
    {
        SchoolSlider::insert([

            [
                'name_ar' => 'مدارس الشمس الحديثة',
                'name_en' => 'Modern Sun Schools',
                'logo' => 'img\Modern Al Shams School1.jpeg',
                'sort_order' => 1,
                'status' => true,
            ],

            [
                'name_ar' => 'مدرسة راهبات سيدة المعونة',
                'name_en' => 'Our Lady School',
                'logo' => 'img\Notre Dame de la Secours Sisters School2.jpeg',
                'sort_order' => 2,
                'status' => true,
            ],

            [
                'name_ar' => 'مدرسة وينشستر البريطانية',
                'name_en' => 'Winchester British School',
                'logo' => 'img\WhatsApp Image 2026-08-01 at 8.55.53 PM3.jpeg',
                'sort_order' => 3,
                'status' => true,
            ],

            [
                'name_ar' => 'مدارس النيل الدولية',
                'name_en' => 'Nile International Schools',
                'logo' => 'img\Nile International School4.jpeg',
                'sort_order' => 4,
                'status' => true,
            ],

            [
                'name_ar' => 'مدارس المستقبل الحديثة',
                'name_en' => 'Future Modern Schools',
                'logo' => 'img\Modern Future School5.jpeg',
                'sort_order' => 5,
                'status' => true,
            ],

            [
                'name_ar' => 'مدرسة الأمل الخاصة',
                'name_en' => 'Hope Private School',
                'logo' => 'img\El Amal Private School6.jpeg',
                'sort_order' => 6,
                'status' => true,
            ],

            [
                'name_ar' => 'مدارس القاهرة الجديدة',
                'name_en' => 'New Cairo Schools',
                'logo' => 'img\New Cairo Schools7.jpeg',
                'sort_order' => 7,
                'status' => true,
            ],

            [
                'name_ar' => 'مدارس الإبداع الدولية',
                'name_en' => 'Creativity International Schools',
                'logo' => 'img\Ebdaah International School8.jpeg',
                'sort_order' => 8,
                'status' => true,
            ],

            [
                'name_ar' => 'مدرسة النور الحديثة',
                'name_en' => 'Al Noor Modern School',
                'logo' => 'img\Al Noor Modern School9.jpeg',
                'sort_order' => 9,
                'status' => true,
            ],

            [
                'name_ar' => 'مدارس الصفوة التعليمية',
                'name_en' => 'Safwa Educational Schools',
                'logo' => 'img\Al Safwa Educational Schools10.jpeg',
                'sort_order' => 10,
                'status' => true,
            ],

            [
                'name_ar' => 'مدارس الريادة الدولية',
                'name_en' => 'Pioneers International Schools',
                'logo' => 'imgs/Al Riyadah International School11.jpeg',
                'sort_order' => 11,
                'status' => true,
            ],

            [
                'name_ar' => 'مدرسة جرين فالي',
                'name_en' => 'Green Valley School',
                'logo' => 'imgs/Green Valley School12.jpeg',
                'sort_order' => 12,
                'status' => true,
            ],

            [
                'name_ar' => 'مدارس المعرفة الحديثة',
                'name_en' => 'Modern Knowledge Schools',
                'logo' => 'imgs/Modern Knowledge Schools13.jpeg',
                'sort_order' => 13,
                'status' => true,
            ],

            [
                'name_ar' => 'مدرسة المستقبل الدولية',
                'name_en' => 'Future International School',
                'logo' => 'imgs/Future International School14.jpeg',
                'sort_order' => 14,
                'status' => true,
            ],

            [
                'name_ar' => 'مدارس الأجيال الجديدة',
                'name_en' => 'New Generations Schools',
                'logo' => 'imgs/New Generation Schools15.jpeg',
                'sort_order' => 15,
                'status' => true,
            ],

            [
                'name_ar' => 'مدرسة فيوتشر ستارز',
                'name_en' => 'Future Stars School',
                'logo' => 'imgs/Future Stars School16.jpeg',
                'sort_order' => 16,
                'status' => true,
            ],

            [
                'name_ar' => 'مدارس الرواد',
                'name_en' => 'Al Rowad Schools',
            'logo' => 'imgs/Al Rowad Schools17.jpeg',
                'sort_order' => 17,
                'status' => true,
            ],

            [
                'name_ar' => 'مدرسة كوينز الدولية',
                'name_en' => 'Queens International School',
      
                'logo' => 'imgs/Queens International School18.jpeg',
                'sort_order' => 18,
                'status' => true,
            ],

            [
                'name_ar' => 'مدارس التميز',
                'name_en' => 'Excellence Schools',
                'logo' => 'imgs/Tamayouz Schools19.jpeg',
                'sort_order' => 19,
                'status' => true,
            ],

            [
                'name_ar' => 'مدرسة الأفق الجديد',
                'name_en' => 'New Horizon School',
                'logo' => 'imgs/New Horizon School20.jpeg',
                'sort_order' => 20,
                'status' => true,
            ],

        ]);
    }
}