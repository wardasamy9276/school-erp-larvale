<?php

namespace Database\Seeders;

use App\Models\AcademicStage;
use Illuminate\Database\Seeder;

class AcademicStageSeeder extends Seeder
{
    public function run(): void
    {
        $stages = [
            [
                'stage_key' => 'primary',
                'badge_ar' => 'الصف 1 - 6',
                'badge_en' => 'Grades 1 - 6',
                'title_ar' => 'المرحلة الابتدائية',
                'title_en' => 'Primary Stage',
                'description_ar' => 'نركز في المرحلة الابتدائية على بناء التفكير النقدي وتطوير المهارات الأكاديمية والاجتماعية في بيئة تعليمية آمنة تنمي شغف الاستكشاف لدى الطفل.',
                'description_en' => 'We focus on building critical thinking and developing academic and social skills in a safe environment that nurtures curiosity.',
                'features_ar' => [
                    'تأسيس قوي في اللغات والعلوم والرياضيات',
                    'استخدام الوسائل التفاعلية والتقنيات الذكية',
                    'برامج تنمية المهارات السلوكية والقيادية',
                    'متابعة دورية مستمرة مع أولياء الأمور',
                ],
                'features_en' => [
                    'Strong foundation in languages, science, and math',
                    'Interactive tools and smart technologies',
                    'Behavioral and leadership skill development',
                    'Continuous parent-teacher alignment',
                ],
                'icon' => '🌱',
               'header_bg' => 'bg-indigo-950 text-indigo-50',
                'badge_bg' => 'bg-indigo-900 text-amber-300',
                'accent_color' => 'text-slate-800',
            ],
            [
                'stage_key' => 'preparatory',
                'badge_ar' => 'الصف 7 - 9',
                'badge_en' => 'Grades 7 - 9',
                'title_ar' => 'المرحلة الإعدادية',
                'title_en' => 'Preparatory Stage',
                'description_ar' => 'مرحلة محورية تهدف إلى تمكين الطالب من أدوات البحث العلمي، والتحليل المنطقي، واستكشاف مجالات اهتمامه المختلفة لتحديد مساره بثقة.',
                'description_en' => 'A pivotal stage aimed at empowering students with scientific research tools, logical analysis, and interest exploration.',
                'features_ar' => [
                    'منهجية حل المشكلات والتفكير العلمي',
                    'معامل ومختبرات متطورة للتطبيقات العملية',
                    'تعزيز مهارات البحث والدراسة المستقلة',
                    'إرشاد أكاديمي ونفسي مستمر للطلاب',
                ],
                'features_en' => [
                    'Problem-solving and scientific query methods',
                    'Advanced science and technology labs',
                    'Enhancing research and independent study',
                    'Continuous academic and personal guidance',
                ],
                'icon' => '🚀',
              'header_bg' => 'bg-indigo-950 text-indigo-50',
                'badge_bg' => 'bg-indigo-900 text-amber-300',
                'accent_color' => 'text-sky-900',
            ],
            [
                'stage_key' => 'secondary',
                'badge_ar' => 'الصف 10 - 12',
                'badge_en' => 'Grades 10 - 12',
                'title_ar' => 'المرحلة الثانوية',
                'title_en' => 'Secondary Stage',
                'description_ar' => 'نعد طلابنا للتفوق في الامتحانات المؤهلة للجامعات المحلية والدولية، مع توفير برامج التوجيه الجامعي والمهني لمواكبة سوق العمل.',
                'description_en' => 'Preparing students for top university admissions with career guidance and modern marketplace skill sets.',
                'features_ar' => [
                    'برامج مكثفة ومتقدمة للمواد العلمية والأدبية',
                    'تدريب مستمر على اختبارات القبول الجامعي',
                    'جلسات توجيه مهني وجامعي مع خبراء',
                    'تطوير مهارات العرض والعمل الجماعي',
                ],
                'features_en' => [
                    'Advanced intensive scientific & literary curricula',
                    'Continuous university entry exam practice',
                    'Expert-led career counseling sessions',
                    'Presentation and team collaboration skills',
                ],
                'icon' => '🎓',
                'header_bg' => 'bg-indigo-950 text-indigo-50',
                'badge_bg' => 'bg-indigo-900 text-amber-300',
                'accent_color' => 'text-indigo-950',
            ],
        ];

        foreach ($stages as $stage) {
            AcademicStage::updateOrCreate(['stage_key' => $stage['stage_key']], $stage);
        }
    }
}