<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LmsSystemSection;

class LmsSystemSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [

            /*
            |--------------------------------------------------------------------------
            | Teacher
            |--------------------------------------------------------------------------
            */

            [
                'role' => 'teacher',
                'icon' => '📝',
                'title_ar' => 'إنشاء اختبارات عبر الإنترنت',
                'title_en' => 'Online Exams',
                'desc_ar' => 'تصميم ونشر اختبارات تفاعلية للطلاب بكل سهولة.',
                'desc_en' => 'Create and publish interactive online exams with ease.',
            ],
            [
                'role' => 'teacher',
                'icon' => '📚',
                'title_ar' => 'إضافة واجبات منزلية',
                'title_en' => 'Homework Management',
                'desc_ar' => 'إرفاق الواجبات وتحديد مواعيد التسليم ومتابعة الحلول.',
                'desc_en' => 'Assign homework, set deadlines, and track submissions.',
            ],
            [
                'role' => 'teacher',
                'icon' => '📤',
                'title_ar' => 'رفع المرفقات والفيديوهات',
                'title_en' => 'Uploads & Videos',
                'desc_ar' => 'مشاركة الملفات والمحاضرات المسجلة والمواد التعليمية مع الفصول.',
                'desc_en' => 'Share files, recorded lectures, and educational materials.',
            ],
            [
                'role' => 'teacher',
                'icon' => '🧠',
                'title_ar' => 'إدارة الفصول الذكية والتحضيرات',
                'title_en' => 'Smart Classes & Preparation',
                'desc_ar' => 'إدارة الفصول التفاعلية وإعداد التحضيرات الأسبوعية للمناهج.',
                'desc_en' => 'Manage smart classes and prepare weekly lesson plans.',
            ],
            [
                'role' => 'teacher',
                'icon' => '📅',
                'title_ar' => 'الخطط وجداول الحصص',
                'title_en' => 'Schedules & Plans',
                'desc_ar' => 'الاطلاع على الجداول الدراسية والخطط الأسبوعية وتنظيم الحصص.',
                'desc_en' => 'View timetables, organize classes, and manage weekly plans.',
            ],
            [
                'role' => 'teacher',
                'icon' => '💬',
                'title_ar' => 'رصد النتائج والمحادثات',
                'title_en' => 'Results & Chat',
                'desc_ar' => 'رصد الدرجات وإدارة المحادثات والتواصل المباشر مع الطلاب.',
                'desc_en' => 'Record grades and communicate directly with students.',
            ],
            [
                'role' => 'teacher',
                'icon' => '📊',
                'title_ar' => 'تقارير أداء الطلاب',
                'title_en' => 'Student Performance Reports',
                'desc_ar' => 'عرض تقارير تفصيلية عن مستوى الطلاب وتقدمهم الدراسي.',
                'desc_en' => 'View detailed reports about student performance and progress.',
            ],
            [
                'role' => 'teacher',
                'icon' => '✅',
                'title_ar' => 'تصحيح الواجبات والاختبارات',
                'title_en' => 'Grading & Assessment',
                'desc_ar' => 'تصحيح إجابات الطلاب وإضافة الملاحظات والدرجات بسهولة.',
                'desc_en' => 'Grade student work and provide feedback with ease.',
            ],
            [
                'role' => 'teacher',
                'icon' => '📢',
                'title_ar' => 'إرسال الإعلانات',
                'title_en' => 'Announcements',
                'desc_ar' => 'إرسال الإعلانات والتنبيهات المهمة للطلاب وأولياء الأمور.',
                'desc_en' => 'Send important announcements and notifications.',
            ],
            [
                'role' => 'teacher',
                'icon' => '🎥',
                'title_ar' => 'إدارة الحصص المباشرة',
                'title_en' => 'Live Classes',
                'desc_ar' => 'إنشاء وإدارة الحصص الافتراضية والتفاعل المباشر مع الطلاب.',
                'desc_en' => 'Create and manage live virtual classes.',
            ],
            [
                'role' => 'teacher',
                'icon' => '📂',
                'title_ar' => 'مكتبة المحتوى التعليمي',
                'title_en' => 'Educational Content Library',
                'desc_ar' => 'تنظيم الدروس والملفات والأنشطة داخل مكتبة تعليمية متكاملة.',
                'desc_en' => 'Organize lessons, files, and activities in one library.',
            ],
            [
                'role' => 'teacher',
                'icon' => '🔔',
                'title_ar' => 'التنبيهات والإشعارات',
                'title_en' => 'Alerts & Notifications',
                'desc_ar' => 'استقبال التنبيهات الخاصة بالحصص والواجبات والمهام الجديدة.',
                'desc_en' => 'Receive alerts about classes, assignments, and tasks.',
            ],
            [
                'role' => 'teacher',
                'icon' => '🗓️',
                'title_ar' => 'التقويم الأكاديمي',
                'title_en' => 'Academic Calendar',
                'desc_ar' => 'متابعة مواعيد الاختبارات والفعاليات والإجازات المدرسية.',
                'desc_en' => 'Track exams, events, and school holidays.',
            ],
            [
                'role' => 'teacher',
                'icon' => '👥',
                'title_ar' => 'إدارة الطلاب والفصول',
                'title_en' => 'Classroom Management',
                'desc_ar' => 'عرض قوائم الطلاب وتنظيم الفصول والمجموعات الدراسية.',
                'desc_en' => 'Manage students, classes, and learning groups.',
            ],

            /*
            |--------------------------------------------------------------------------
            | Student
            |--------------------------------------------------------------------------
            */

            [
                'role' => 'student',
                'icon' => '📊',
                'title_ar' => 'استعراض الواجبات والنتائج',
                'title_en' => 'Homework & Results',
                'desc_ar' => 'متابعة الواجبات المطلوبة والدرجات والاختبارات بدقة.',
                'desc_en' => 'Track assignments, grades, and exams accurately.',
            ],
            [
                'role' => 'student',
                'icon' => '🎬',
                'title_ar' => 'المرفقات والوسائط',
                'title_en' => 'Media & Files',
                'desc_ar' => 'عرض الصور والفيديوهات والمستندات المرسلة من المعلمين.',
                'desc_en' => 'View media, videos, and files shared by teachers.',
            ],
            [
                'role' => 'student',
                'icon' => '💻',
                'title_ar' => 'الدخول إلى الفصول الذكية',
                'title_en' => 'Smart Classes',
                'desc_ar' => 'حضور الحصص التفاعلية المباشرة عبر الإنترنت بسهولة.',
                'desc_en' => 'Attend interactive virtual classes online.',
            ],
            [
                'role' => 'student',
                'icon' => '🗓️',
                'title_ar' => 'الجداول والخطط المدرسية',
                'title_en' => 'Schedules & Plans',
                'desc_ar' => 'الاطلاع على جدول الحصص اليومي والخطط الدراسية.',
                'desc_en' => 'Check daily schedules and academic plans.',
            ],
            [
                'role' => 'student',
                'icon' => '🗂️',
                'title_ar' => 'مخزن المحتوى الخاص',
                'title_en' => 'Personal Storage',
                'desc_ar' => 'حفظ الفيديوهات والصور والمستندات التعليمية في مكان خاص.',
                'desc_en' => 'Store educational videos, images, and documents securely.',
            ],
            [
                'role' => 'student',
                'icon' => '💬',
                'title_ar' => 'المحادثات المباشرة',
                'title_en' => 'Direct Messaging',
                'desc_ar' => 'إجراء محادثات مباشرة مع المعلمين أو زملاء الدراسة.',
                'desc_en' => 'Chat directly with teachers and classmates.',
            ],
            [
                'role' => 'student',
                'icon' => '📖',
                'title_ar' => 'المناهج والدروس',
                'title_en' => 'Courses & Lessons',
                'desc_ar' => 'الوصول إلى جميع الدروس والوحدات التعليمية بسهولة.',
                'desc_en' => 'Access all courses, lessons, and learning units.',
            ],
            [
                'role' => 'student',
                'icon' => '🎯',
                'title_ar' => 'متابعة التقدم الدراسي',
                'title_en' => 'Learning Progress',
                'desc_ar' => 'متابعة نسبة الإنجاز ومعرفة مستوى التقدم في كل مادة.',
                'desc_en' => 'Track completion rates and progress in every subject.',
            ],
            [
                'role' => 'student',
                'icon' => '📥',
                'title_ar' => 'تسليم الواجبات إلكترونياً',
                'title_en' => 'Online Homework Submission',
                'desc_ar' => 'رفع الواجبات والملفات وإرسالها إلى المعلم مباشرة.',
                'desc_en' => 'Upload and submit assignments directly to teachers.',
            ],
            [
                'role' => 'student',
                'icon' => '🏆',
                'title_ar' => 'الإنجازات والشهادات',
                'title_en' => 'Achievements & Certificates',
                'desc_ar' => 'عرض الإنجازات والشهادات التي تم الحصول عليها.',
                'desc_en' => 'View earned achievements and certificates.',
            ],
            [
                'role' => 'student',
                'icon' => '🔔',
                'title_ar' => 'الإشعارات والتنبيهات',
                'title_en' => 'Notifications',
                'desc_ar' => 'استقبال إشعارات الواجبات والاختبارات والحصص الجديدة.',
                'desc_en' => 'Receive notifications about assignments and classes.',
            ],
            [
                'role' => 'student',
                'icon' => '❓',
                'title_ar' => 'بنك الأسئلة',
                'title_en' => 'Question Bank',
                'desc_ar' => 'التدرب على أسئلة متنوعة والاستعداد للاختبارات.',
                'desc_en' => 'Practice with different questions and prepare for exams.',
            ],
            [
                'role' => 'student',
                'icon' => '📈',
                'title_ar' => 'تحليل المستوى الدراسي',
                'title_en' => 'Academic Analytics',
                'desc_ar' => 'معرفة نقاط القوة والموضوعات التي تحتاج إلى تحسين.',
                'desc_en' => 'Identify strengths and areas that need improvement.',
            ],
            [
                'role' => 'student',
                'icon' => '📅',
                'title_ar' => 'التقويم الأكاديمي',
                'title_en' => 'Academic Calendar',
                'desc_ar' => 'متابعة مواعيد الاختبارات والأنشطة والإجازات المدرسية.',
                'desc_en' => 'Track exams, activities, and school holidays.',
            ],
            [
                'role' => 'student',
                'icon' => '⭐',
                'title_ar' => 'التقييمات والملاحظات',
                'title_en' => 'Feedback & Evaluations',
                'desc_ar' => 'عرض ملاحظات المعلمين والتقييمات الخاصة بالأداء.',
                'desc_en' => 'View teacher feedback and performance evaluations.',
            ],

            /*
            |--------------------------------------------------------------------------
            | Parent
            |--------------------------------------------------------------------------
            */

            [
                'role' => 'parent',
                'icon' => '👁️',
                'title_ar' => 'متابعة الواجبات والوسائط',
                'title_en' => 'Homework & Media',
                'desc_ar' => 'معرفة الواجبات والاختبارات والصور والفيديوهات الخاصة بالأبناء.',
                'desc_en' => 'Monitor children’s assignments, exams, and media.',
            ],
            [
                'role' => 'parent',
                'icon' => '📑',
                'title_ar' => 'الخطط وتوزيع المناهج',
                'title_en' => 'Curriculum Plans',
                'desc_ar' => 'الاطلاع على الجداول والخطط الأسبوعية وخطة توزيع المناهج.',
                'desc_en' => 'View schedules, weekly plans, and curriculum distribution.',
            ],
            [
                'role' => 'parent',
                'icon' => '📈',
                'title_ar' => 'تقييمات الأبناء والنتائج',
                'title_en' => 'Evaluations & Grades',
                'desc_ar' => 'متابعة تقييمات الأبناء في المواد والنتائج الدورية.',
                'desc_en' => 'Follow student evaluations and academic results.',
            ],
            [
                'role' => 'parent',
                'icon' => '💳',
                'title_ar' => 'كشف الحساب المالي',
                'title_en' => 'Financial Statement',
                'desc_ar' => 'متابعة الحسابات المالية ومعرفة مواعيد الأقساط المستحقة.',
                'desc_en' => 'Track financial statements and installment due dates.',
            ],
            [
                'role' => 'parent',
                'icon' => '📄',
                'title_ar' => 'مطالبات الأقساط',
                'title_en' => 'Installment Claims',
                'desc_ar' => 'إمكانية عرض وطباعة مطالبات الأقساط بكل سهولة.',
                'desc_en' => 'View and print installment payment claims easily.',
            ],
            [
                'role' => 'parent',
                'icon' => '📅',
                'title_ar' => 'متابعة جدول الحصص',
                'title_en' => 'Class Schedule',
                'desc_ar' => 'معرفة جدول الحصص اليومي ومواعيد الأنشطة المدرسية.',
                'desc_en' => 'Check daily class schedules and school activities.',
            ],
            [
                'role' => 'parent',
                'icon' => '🔔',
                'title_ar' => 'الإشعارات والتنبيهات',
                'title_en' => 'Alerts & Notifications',
                'desc_ar' => 'استقبال التنبيهات المهمة الخاصة بالأبناء والمدرسة.',
                'desc_en' => 'Receive important alerts about students and school.',
            ],
            [
                'role' => 'parent',
                'icon' => '💬',
                'title_ar' => 'التواصل مع المعلمين',
                'title_en' => 'Teacher Communication',
                'desc_ar' => 'التواصل المباشر مع المعلمين والاستفسار عن مستوى الأبناء.',
                'desc_en' => 'Communicate directly with teachers about student progress.',
            ],
            [
                'role' => 'parent',
                'icon' => '📝',
                'title_ar' => 'متابعة الحضور والغياب',
                'title_en' => 'Attendance Tracking',
                'desc_ar' => 'متابعة حضور وغياب الأبناء واستقبال التنبيهات الفورية.',
                'desc_en' => 'Track attendance and receive absence notifications.',
            ],
            [
                'role' => 'parent',
                'icon' => '🏅',
                'title_ar' => 'الإنجازات والشهادات',
                'title_en' => 'Achievements & Certificates',
                'desc_ar' => 'عرض إنجازات الأبناء والشهادات والجوائز التي حصلوا عليها.',
                'desc_en' => 'View student achievements, certificates, and awards.',
            ],
            [
                'role' => 'parent',
                'icon' => '📊',
                'title_ar' => 'تقارير الأداء الدراسي',
                'title_en' => 'Academic Performance Reports',
                'desc_ar' => 'عرض تقارير شاملة عن مستوى الأبناء وتقدمهم الدراسي.',
                'desc_en' => 'View comprehensive reports about academic performance.',
            ],
            [
                'role' => 'parent',
                'icon' => '📢',
                'title_ar' => 'إعلانات المدرسة',
                'title_en' => 'School Announcements',
                'desc_ar' => 'متابعة أحدث أخبار المدرسة والفعاليات والإعلانات الرسمية.',
                'desc_en' => 'Stay updated with school news, events, and announcements.',
            ],
            [
                'role' => 'parent',
                'icon' => '🎓',
                'title_ar' => 'متابعة المسار التعليمي',
                'title_en' => 'Learning Journey',
                'desc_ar' => 'متابعة تطور الأبناء والمهارات التي تم اكتسابها خلال العام.',
                'desc_en' => 'Follow student development and learning achievements.',
            ],
            [
                'role' => 'parent',
                'icon' => '📆',
                'title_ar' => 'التقويم المدرسي',
                'title_en' => 'School Calendar',
                'desc_ar' => 'معرفة مواعيد الاختبارات والأنشطة والإجازات والمناسبات.',
                'desc_en' => 'Track exams, activities, holidays, and school events.',
            ],
            [
                'role' => 'parent',
                'icon' => '🧾',
                'title_ar' => 'سجل المدفوعات',
                'title_en' => 'Payment History',
                'desc_ar' => 'عرض جميع المدفوعات السابقة والمبالغ المستحقة.',
                'desc_en' => 'View previous payments and outstanding balances.',
            ],
        ];

        foreach ($sections as $section) {
            LmsSystemSection::create($section);
        }
    }
}

