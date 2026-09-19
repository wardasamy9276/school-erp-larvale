<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [

            // =========================
            // تكنولوجيا - 6 كورسات
            // =========================

            [
                'course_id' => 'tech-1',
                'title' => 'أساسيات البرمجة وعلوم الحاسب للأطفال',
                'category' => 'تكنولوجيا',
                'description' => 'دورة تفاعلية تهدف لتعليم الأطفال مبادئ البرمجة والتفكير المنطقي باستخدام أحدث الوسائل.',
                'instructor_name' => 'أ. أحمد محمود',
                'instructor_role' => 'معلم حاسب آلي',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&h=100&fit=crop',
                'duration' => '8 أسابيع',
                'lessons_count' => 24,
                'students_count' => 120,
                'rating' => 4.9,
                'price' => 'مجاني',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'tech-2',
                'title' => 'الروبوتات التعليمية ومشاريع الذكاء الاصطناعي',
                'category' => 'تكنولوجيا',
                'description' => 'اكتشف عالم الروبوتات وتصميم الدوائر الذكية وبرمجتها بطريقة عملية وممتعة.',
                'instructor_name' => 'م. خالد عمر',
                'instructor_role' => 'مهندس ميكاترونكس',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop',
                'duration' => '10 أسابيع',
                'lessons_count' => 30,
                'students_count' => 150,
                'rating' => 4.9,
                'price' => '200 ر.س',
                'image' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'tech-3',
                'title' => 'تصميم واجهات المستخدم UI/UX للمبتدئين',
                'category' => 'تكنولوجيا',
                'description' => 'تعلم أساسيات تصميم التطبيقات والمواقع وجعلها سهلة وجذابة للمستخدمين.',
                'instructor_name' => 'أ. ريم خالد',
                'instructor_role' => 'مصممة واجهات',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&h=100&fit=crop',
                'duration' => '6 أسابيع',
                'lessons_count' => 18,
                'students_count' => 90,
                'rating' => 4.8,
                'price' => '120 ر.س',
                'image' => 'https://images.unsplash.com/photo-1581291518633-83b4ebd1d83e?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'tech-4',
                'title' => 'تطوير تطبيقات الجوال بلغة سويفت',
                'category' => 'تكنولوجيا',
                'description' => 'اصنع تطبيقاتك الخاصة لأجهزة آبل بكل مساعدة وسهولة من الصفر حتى الاحتراف.',
                'instructor_name' => 'م. طارق العلي',
                'instructor_role' => 'مطور تطبيقات',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop',
                'duration' => '12 أسبوعاً',
                'lessons_count' => 36,
                'students_count' => 210,
                'rating' => 5.0,
                'price' => '250 ر.س',
                'image' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'tech-5',
                'title' => 'مقدمة في الأمن السيبراني وحماية البيانات',
                'category' => 'تكنولوجيا',
                'description' => 'تعرف على كيفية تأمين حساباتك الشخصية وفهم أساسيات الحماية الرقمية.',
                'instructor_name' => 'د. سامر النجار',
                'instructor_role' => 'خبير أمن معلومات',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop',
                'duration' => '5 أسابيع',
                'lessons_count' => 15,
                'students_count' => 140,
                'rating' => 4.7,
                'price' => 'مجاني',
                'image' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'tech-6',
                'title' => 'تحليل البيانات باستخدام بايثون',
                'category' => 'تكنولوجيا',
                'description' => 'دورة عملية لتحويل البيانات العشوائية إلى رسومات بيانية وتقارير مفيدة.',
                'instructor_name' => 'أ. هبة الله',
                'instructor_role' => 'محللة بيانات',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&h=100&fit=crop',
                'duration' => '8 أسابيع',
                'lessons_count' => 20,
                'students_count' => 180,
                'rating' => 4.9,
                'price' => '180 ر.س',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop',
            ],

            // =========================
            // لغات وترجمة - 6 كورسات
            // =========================

            [
                'course_id' => 'lang-1',
                'title' => 'البرنامج المتقدم للغة الإنجليزية (تحدث وكتابة)',
                'category' => 'لغات وترجمة',
                'description' => 'تطوير مهارات المحادثة والاستماع والقواعد بأسلوب تفاعلي يناسب مختلف المراحل.',
                'instructor_name' => 'د. سارة أحمد',
                'instructor_role' => 'خريجة تدريس دولي',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=100&h=100&fit=crop',
                'duration' => '12 أسبوعاً',
                'lessons_count' => 36,
                'students_count' => 245,
                'rating' => 4.8,
                'price' => '150 ر.س',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'lang-2',
                'title' => 'أساسيات الترجمة الفورية والتحريرية',
                'category' => 'لغات وترجمة',
                'description' => 'تعلم قواعد وأصول الترجمة الاحترافية بين اللغة العربية والإنجليزية بدقة.',
                'instructor_name' => 'أ. ماجد عبد الله',
                'instructor_role' => 'مترجم معتمد',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop',
                'duration' => '6 أسابيع',
                'lessons_count' => 18,
                'students_count' => 110,
                'rating' => 4.9,
                'price' => '130 ر.س',
                'image' => 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'lang-3',
                'title' => 'اللغة الفرنسية للمبتدئين من الصفر',
                'category' => 'لغات وترجمة',
                'description' => 'ابدأ رحلتك في تعلم الفرنسية بطريقة ممتعة وبسيطة وسهلة الفهم.',
                'instructor_name' => 'أ. ماري لوران',
                'instructor_role' => 'معلمة لغة فرنسية',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&h=100&fit=crop',
                'duration' => '8 أسابيع',
                'lessons_count' => 24,
                'students_count' => 95,
                'rating' => 4.7,
                'price' => 'مجاني',
                'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'lang-4',
                'title' => 'مهارات الإلقاء والمحادثة باللغة الإنجليزية',
                'category' => 'لغات وترجمة',
                'description' => 'تخلص من الخوف وتحدث بطلاقة أمام الجمهور والنقاشات الحية.',
                'instructor_name' => 'د. سارة أحمد',
                'instructor_role' => 'مدربة محادثة',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=100&h=100&fit=crop',
                'duration' => '4 أسابيع',
                'lessons_count' => 12,
                'students_count' => 160,
                'rating' => 4.9,
                'price' => '90 ر.س',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'lang-5',
                'title' => 'اللغة الألمانية للمراحل الدراسية',
                'category' => 'لغات وترجمة',
                'description' => 'أساسيات القواعد والمفردات الألمانية بطرق تدريس حديثة.',
                'instructor_name' => 'أ. هانس فيبر',
                'instructor_role' => 'معلم لغة ألمانية',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop',
                'duration' => '10 أسابيع',
                'lessons_count' => 30,
                'students_count' => 75,
                'rating' => 4.6,
                'price' => '160 ر.س',
                'image' => 'https://images.unsplash.com/photo-1527525433984-7e54c758f142?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'lang-6',
                'title' => 'إعداد اختبارات الإنجليزي الدولية (IELTS / TOEFL)',
                'category' => 'لغات وترجمة',
                'description' => 'استراتيجيات مجربة للحصول على أعلى الدرجات في اختبارات إتقان اللغة.',
                'instructor_name' => 'د. جون سميث',
                'instructor_role' => 'مختبر دولي',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop',
                'duration' => '8 أسابيع',
                'lessons_count' => 25,
                'students_count' => 220,
                'rating' => 5.0,
                'price' => '220 ر.س',
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=600&h=400&fit=crop',
            ],

            // =========================
            // تطوير ذاتي - 6 كورسات
            // =========================

            [
                'course_id' => 'self-1',
                'title' => 'تنمية الذاكرة ومهارات التفكير الإبداعي',
                'category' => 'تطوير ذاتي',
                'description' => 'تقنيات حديثة لزيادة التركيز، سرعة الحفظ، وتنظيم الوقت للتفوق الدراسي.',
                'instructor_name' => 'أ. محمد إبراهيم',
                'instructor_role' => 'مدرب تنمية بشرية',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop',
                'duration' => '4 أسابيع',
                'lessons_count' => 12,
                'students_count' => 95,
                'rating' => 5.0,
                'price' => '100 ر.س',
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'self-2',
                'title' => 'فن الإلقاء والخطابة وثقة النفس للشباب',
                'category' => 'تطوير ذاتي',
                'description' => 'كيف تقف أمام الجمهور وتلقي خطاباً مؤثراً بثبات وجاذبية.',
                'instructor_name' => 'أ. ليلى حسن',
                'instructor_role' => 'مدربة مهارات حياة',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&h=100&fit=crop',
                'duration' => '5 أسابيع',
                'lessons_count' => 15,
                'students_count' => 130,
                'rating' => 4.8,
                'price' => 'مجاني',
                'image' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'self-3',
                'title' => 'إدارة الوقت وتنظيم جدول المذاكرة اليومي',
                'category' => 'تطوير ذاتي',
                'description' => 'تخلص من التسويف وضاعف إنجازك الدراسي واليومي بخطوات بسيطة.',
                'instructor_name' => 'أ. محمد إبراهيم',
                'instructor_role' => 'مدرب تنمية بشرية',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop',
                'duration' => '3 أسابيع',
                'lessons_count' => 9,
                'students_count' => 200,
                'rating' => 4.9,
                'price' => '70 ر.س',
                'image' => 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'self-4',
                'title' => 'مهارات القيادة وحل المشكلات للناشئين',
                'category' => 'تطوير ذاتي',
                'description' => 'بناء الشخصية القيادية القادرة على اتخاذ القرار الصحيح في الأوقات الصعبة.',
                'instructor_name' => 'د. حسام الدين',
                'instructor_role' => 'استشاري تربوي',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop',
                'duration' => '6 أسابيع',
                'lessons_count' => 18,
                'students_count' => 85,
                'rating' => 4.7,
                'price' => '110 ر.س',
                'image' => 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'self-5',
                'title' => 'الذكاء العاطفي وبناء العلاقات الإيجابية',
                'category' => 'تطوير ذاتي',
                'description' => 'كيف تفهم مشاعرك ومشاعر الآخرين لتحسين علاقاتك الاجتماعية.',
                'instructor_name' => 'أ. ليلى حسن',
                'instructor_role' => 'مدربة مهارات حياة',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&h=100&fit=crop',
                'duration' => '4 أسابيع',
                'lessons_count' => 12,
                'students_count' => 115,
                'rating' => 4.9,
                'price' => '90 ر.س',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'self-6',
                'title' => 'أساسيات ريادة الأعمال ومشاريع الطلاب',
                'category' => 'تطوير ذاتي',
                'description' => 'كيف تحول فكرتك البسيطة إلى مشروع تجاري ناجح ومستدام.',
                'instructor_name' => 'أ. زياد عبد الله',
                'instructor_role' => 'رائد أعمال',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop',
                'duration' => '7 أسابيع',
                'lessons_count' => 21,
                'students_count' => 140,
                'rating' => 4.8,
                'price' => '190 ر.س',
                'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=600&h=400&fit=crop',
            ],

            // =========================
            // رياضيات - 6 كورسات
            // =========================

            [
                'course_id' => 'math-1',
                'title' => 'أسرار التفوق في الرياضيات والقدرات',
                'category' => 'رياضيات',
                'description' => 'استراتيجيات ذهنية وحلول سريعة للمسائل المعقدة واختبارات القدرات.',
                'instructor_name' => 'أ. فاطمة الزهراء',
                'instructor_role' => 'معلمة رياضيات خبيرة',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=100&h=100&fit=crop',
                'duration' => '6 أسابيع',
                'lessons_count' => 18,
                'students_count' => 310,
                'rating' => 4.7,
                'price' => 'مجاني',
                'image' => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'math-2',
                'title' => 'المهارات المتقدمة في الجبر والهندسة',
                'category' => 'رياضيات',
                'description' => 'فهم عميق للنظريات الرياضية وطرق حل المسائل بطرق إبداعية.',
                'instructor_name' => 'د. إبراهيم عادل',
                'instructor_role' => 'أستاذ رياضيات',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop',
                'duration' => '8 أسابيع',
                'lessons_count' => 24,
                'students_count' => 140,
                'rating' => 4.9,
                'price' => '130 ر.س',
                'image' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'math-3',
                'title' => 'الحساب الذهني السريع وتنمية الذكاء',
                'category' => 'رياضيات',
                'description' => 'تدريبات يومية لحساب العمليات الكبيرة في سرعة البرق بدون آلة حاسبة.',
                'instructor_name' => 'أ. فاطمة الزهراء',
                'instructor_role' => 'معلمة رياضيات خبيرة',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=100&h=100&fit=crop',
                'duration' => '4 أسابيع',
                'lessons_count' => 12,
                'students_count' => 230,
                'rating' => 5.0,
                'price' => '80 ر.س',
                'image' => 'https://images.unsplash.com/photo-1596495577886-d920f1fb7238?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'math-4',
                'title' => 'مقدمة في علم الإحصاء والاحتمالات',
                'category' => 'رياضيات',
                'description' => 'تطبيق مفاهيم الإحصاء وتحليل الاحتمالات بأسلوب سهل وبسيط.',
                'instructor_name' => 'د. إبراهيم عادل',
                'instructor_role' => 'أستاذ رياضيات',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop',
                'duration' => '5 أسابيع',
                'lessons_count' => 15,
                'students_count' => 90,
                'rating' => 4.8,
                'price' => '100 ر.س',
                'image' => 'https://images.unsplash.com/photo-1543269865-cbf427effbad?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'math-5',
                'title' => 'التفاضل والتكامل للمرحلة الثانوية',
                'category' => 'رياضيات',
                'description' => 'شرح مبسط ومفصل لمناهج التفاضل والتكامل مع أمثلة امتحانية.',
                'instructor_name' => 'أ. سعيد عبد الرحيم',
                'instructor_role' => 'معلم أول رياضيات',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop',
                'duration' => '10 أسابيع',
                'lessons_count' => 30,
                'students_count' => 170,
                'rating' => 4.9,
                'price' => '200 ر.س',
                'image' => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600&h=400&fit=crop',
            ],

            [
                'course_id' => 'math-6',
                'title' => 'الأولمبياد في الرياضيات للطلاب المتميزين',
                'category' => 'رياضيات',
                'description' => 'مسائل تحدي واستراتيجيات عليا لحل مسابقات الرياضيات الدولية.',
                'instructor_name' => 'د. إبراهيم عادل',
                'instructor_role' => 'أستاذ رياضيات',
                'instructor_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop',
                'duration' => '12 أسبوعاً',
                'lessons_count' => 36,
                'students_count' => 65,
                'rating' => 5.0,
                'price' => '250 ر.س',
                'image' => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600&h=400&fit=crop',
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}