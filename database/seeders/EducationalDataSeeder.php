<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EducationalStage;
use App\Models\StudentActivity;

class EducationalDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إضافة المراحل الدراسية
        $stages = [
            [
                'stage_key' => 'primary',
                'badge_ar' => 'الصف الأول - الصف السادس',
                'badge_en' => 'Grades 1 - 6',
                'title_ar' => 'المرحلة الابتدائية',
                'title_en' => 'Primary Stage',
                'subtitle_ar' => 'تعليم أساسي متكامل يركز على بناء المهارات والشخصية',
                'subtitle_en' => 'Integrated basic education focusing on skill development',
                'description_ar' => 'نركز في المرحلة الابتدائية على بناء التفكير النقدي وتطوير المهارات الأكاديمية والاجتماعية في بيئة تعليمية آمنة ومحفزة تنمي شغف الاستكشاف لدى الطفل.',
                'description_en' => 'We focus on building critical thinking and developing academic and social skills in a safe, stimulating environment that nurtures curiosity.',
                'features_ar' => [
                    'تأسيس قوي في اللغات (العربية والإنجليزية) والعلوم والرياضيات',
                    'استخدام وسائل التعلم التفاعلي والرقمنة في الفصول',
                    'برامج لتنمية المهارات السلوكية والقيادية المبكرة',
                    'متابعة دورية مستمرة مع أولياء الأمور وتقييم شامل'
                ],
                'features_en' => [
                    'Strong foundation in languages, science, and mathematics',
                    'Interactive digital tools and smart classroom environments',
                    'Early behavioral and leadership skill development programs',
                    'Continuous student evaluation and parent-teacher alignment'
                ],
                'icon' => '🌱',
                'color' => 'from-emerald-500 to-teal-700'
            ],
            [
                'stage_key' => 'preparatory',
                'badge_ar' => 'الصف الأول - الصف الثالث الإعدادي',
                'badge_en' => 'Grades 7 - 9',
                'title_ar' => 'المرحلة الإعدادية',
                'title_en' => 'Preparatory Stage',
                'subtitle_ar' => 'تنمية التفكير والتحليل والاستعداد للمرحلة الثانوية',
                'subtitle_en' => 'Developing critical thinking, analysis, and high school readiness',
                'description_ar' => 'مرحلة انتقالية محورية تهدف إلى تمكين الطالب من أدوات البحث العلمي، والتحليل المنطقي، واستكشاف مجالات اهتمامه المختلفة لتحديد مساره المستقبلي بثقة.',
                'description_en' => 'A pivotal transitional stage aimed at empowering students with scientific research tools, logical analysis, and interest exploration.',
                'features_ar' => [
                    'منهجية تعتمد على حل المشكلات والتفكير العلمي',
                    'معامل ومختبرات متطورة للتطبيقات العملية والعلوم',
                    'تعزيز مهارات البحث والدراسات المستقلة',
                    'إرشاد أكاديمي ونفسي لدعم الطلاب خلال هذه المرحلة'
                ],
                'features_en' => [
                    'Problem-solving and scientific query methodology',
                    'Advanced science and computer laboratories',
                    'Enhancing research and independent study skills',
                    'Academic and psychological guidance programs'
                ],
                'icon' => '🚀',
                'color' => 'from-blue-600 to-indigo-800'
            ],
            [
                'stage_key' => 'secondary',
                'badge_ar' => 'الصف الأول - الصف الثالث الثانوي',
                'badge_en' => 'Grades 10 - 12',
                'title_ar' => 'المرحلة الثانوية',
                'title_en' => 'Secondary Stage',
                'subtitle_ar' => 'إعداد أكاديمي قوي ومتخصص للجامعات والمستقبل',
                'subtitle_en' => 'Strong academic preparation for universities and beyond',
                'description_ar' => 'نعد طلابنا للتفوق في الامتحانات المؤهلة للجامعات المحلية والدولية، مع توفير برامج التوجيه الجامعي وتطوير المهارات المطلوبة في سوق العمل الحديث.',
                'description_en' => 'Preparing students for top local and international university admissions with career guidance and modern marketplace skills.',
                'features_ar' => [
                    'برامج مكثفة ومتقدمة للمواد العلمية والأدبية',
                    'تدريب مستمر على اختبارات القبول الجامعي والدولية',
                    'جلسات توجيه مهني وجامعي مع خبراء متخصصين',
                    'تطوير مهارات العرض والإلقاء والعمل الجماعي'
                ],
                'features_en' => [
                    'Advanced intensive curricula in STEM and Humanities',
                    'Continuous preparation for national & international entry exams',
                    'University guidance and career counseling sessions',
                    'Enhancing public speaking, presentation, and teamwork skills'
                ],
                'icon' => '🎓',
                'color' => 'from-amber-600 to-yellow-800'
            ]
        ];

        foreach ($stages as $stage) {
            EducationalStage::updateOrCreate(['stage_key' => $stage['stage_key']], $stage);
        }

        // 2. إضافة الأنشطة المدرسية
        $activities = [
            [
                'icon' => '⚽',
                'title_ar' => 'الأنشطة الرياضية',
                'title_en' => 'Sports & Athletics',
                'desc_ar' => 'فرق رياضية في كرة القدم، السباحة، كرة السلة، والجمباز لتنمية اللياقة والروح الرياضية.',
                'desc_en' => 'Football, swimming, basketball, and gymnastics teams to build physical fitness.'
            ],
            [
                'icon' => '🎨',
                'title_ar' => 'الفنون التشكيلية والابتكار',
                'title_en' => 'Arts & Creativity',
                'desc_ar' => 'ورش للرسم، النحت، والتصميم الرقمي لاكتشاف وتنمية المواهب الفنية لدى الطلاب.',
                'desc_en' => 'Workshops for painting, sculpting, and digital design to foster creative talent.'
            ],
            [
                'icon' => '🤖',
                'title_ar' => 'الروبوت والبرمجة',
                'title_en' => 'Robotics & Coding',
                'desc_ar' => 'أندية الذكاء الاصطناعي والبرمجة والمشاركة في المسابقات التكنولوجية المحلية والترشح للدولية.',
                'desc_en' => 'AI and coding clubs preparing students for regional and national tech competitions.'
            ],
            [
                'icon' => '🎭',
                'title_ar' => 'المسرح والإلقاء',
                'title_en' => 'Drama & Debate',
                'desc_ar' => 'عروض مسرحية وأندية مناظرة لتعزيز الثقة بالنفس والقدرة على التعبير والخطابة.',
                'desc_en' => 'Theater productions and debate clubs boosting public speaking and self-confidence.'
            ],
            [
                'icon' => '🎼',
                'title_ar' => 'التربية الموسيقية',
                'title_en' => 'Music & Performing Arts',
                'desc_ar' => 'تعليم عزف الآلات الموسيقية والفرق الكورالية المدرسية لتطوير الذوق الفني.',
                'desc_en' => 'Instrument training and school choir programs nurturing musical talent.'
            ],
            [
                'icon' => '🌍',
                'title_ar' => 'الرحلات والمعسكرات',
                'title_en' => 'Trips & Camping',
                'desc_ar' => 'رحلات استكشافية وتعليمية ومعسكرات كشفية لتطوير المهارات الحياتية والاعتماد على النفس.',
                'desc_en' => 'Educational field trips and Scouting camps to build independence and life skills.'
            ]
        ];

        foreach ($activities as $activity) {
            StudentActivity::updateOrCreate(['title_ar' => $activity['title_ar']], $activity);
        }
    }
}