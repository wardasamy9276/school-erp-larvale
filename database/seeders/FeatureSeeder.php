<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feature;

class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        // 1. المنطقة الإدارية
        Feature::create([
            'title_ar' => 'المنطقة الإدارية',
            'title_en' => 'Administrative Area',

            'description_ar' => 'إدارة الهيكل التنظيمي للمدرسة والمراحل الدراسية والصفوف. إعداد السنوات الدراسية والأقسام وتحديد صلاحيات المستخدمين والمدراء. متابعة القرارات الإدارية والتعاميم الرسمية للجامعة أو المجمع المدرسي.

            تنظيم الملفات الإدارية وتخصيص الصلاحيات للموظفين والمعلمين. إدارة الصلاحيات والأدوار، متابعة الأنشطة اليومية للمدرسة، وإصدار الخطابات الرسمية والتقارير التنفيذية الشاملة للقيادة الإدارية.',

            'description_en' => 'Manage organizational structure, educational stages, and grade levels. Configure academic years, departments, and define role-based access controls. Track administrative decisions and official directives.

            Organize administrative records and staff permissions. Oversee daily school operations, issue official documentation, and generate executive summaries for school leadership.'
        ]);

        // 2. إدارة شئون الطلاب
        Feature::create([
            'title_ar' => 'إدارة شئون الطلاب',
            'title_en' => 'Student Affairs Management',

            'description_ar' => 'قبول وتسجيل الطلاب الجدد وتنظيم ملفاتهم الأكاديمية والطبية. متابعة الحضور والغياب اليومي والتأخير، وإدارة نقل الطلاب بين الصفوف والفصول أو المدارس الأخرى.

            استخراج الشهادات وإثباتات القيد، متابعة أولياء الأمور عبر الرسائل الإشعارية، وإنشاء قوائم الطلاب والطباعة الذكية لبطاقات التعريف والتقارير الإحصائية للمراحل التعليمية.',

            'description_en' => 'Handle new student admissions, registration, and academic/medical record management. Track daily attendance, absence, and tardiness, as well as class transfers and school migrations.

            Issue certificates and enrollment proofs, notify parents, generate student rosters, print ID cards, and produce statistical reports across educational levels.'
        ]);

        // 3. إدارة حسابات الطلاب
        Feature::create([
            'title_ar' => 'إدارة حسابات الطلاب',
            'title_en' => 'Student Accounts Management',

            'description_ar' => 'تحديد الرسومات الدراسية والخدمات الإضافية مثل النقل والأنشطة. إصدار الفواتير وتحصيل الأقساط وتسجيل المبالغ المدفوعة والمتبقية مع دعم خيارات الدفع الإلكتروني والتقسيط.

            إدارة الخصومات والمنح الدراسية للطلاب، متابعة المتأخرات وإرسال مطالبات مالية لأولياء الأمور، وإصدار سندات القبض والإرجاع والتقارير المالية الفردية والشاملة.',

            'description_en' => 'Define tuition fees and auxiliary service charges (transportation, activities). Issue invoices, collect installments, and record payments with multi-channel and installment options.

            Manage financial discounts and scholarships, track overdue payments, issue financial notices to parents, print receipts, and generate detailed student ledger reports.'
        ]);

        // 4. إدارة الحسابات العامة
        Feature::create([
           'title_ar' => 'إدارة الحسابات العامة',
            'title_en' => 'General Ledger & Financial Management',

            'description_ar' => 'إدارة شجرة الحسابات والدفاتر المالية والدليل المحاسبي. تسجيل قيود اليومية، مراكز التكلفة، ومتابعة سندات الصرف والقبض وإدارة الحسابات البنكية والمصروفات الإدارية.

            تسوية الحسابات، متابعة الإيرادات والمصروفات العامة، وإصدار التقارير المالية التفصيلية مثل ميزان المراجعة، قائمة الدخل، القوائم المالية، والتقرير المالي النهائي للمؤسسة.',

            'description_en' => 'Manage chart of accounts, ledgers, and accounting structures. Record journal entries, cost centers, payment/receipt vouchers, bank accounts, and operational expenses.

            Perform account reconciliations, track income and expenditures, and generate comprehensive trial balances, income statements, and end-of-year financial reports.'
        ]);

        // 5. المرشد الطلابي
        Feature::create([
            'title_ar' => 'المرشد الطلابي',
            'title_en' => 'Student Counselor Management',

            'description_ar' => 'إضافة تصنيف للمخالفات. إضافة مخالفات على الطلاب. عمل دراسة حالة لطالب معين. عمل تقرير لمخالفات الطلاب. إرسال رسائل SMS لأولياء الأمور لإبلاغهم بمخالفات الطلاب.

            متابعة السلوك الطلابي والحالات الخاصة بالطلاب. تسجيل الملاحظات اليومية والتوصيات الخاصة بكل طالب. إنشاء ملف سلوكي كامل للطالب. متابعة الإجراءات التأديبية وخطط تحسين السلوك. تسجيل الحالات الاجتماعية والنفسية للطلاب. إنشاء تقارير تفصيلية عن المخالفات والحالات الطلابية.',

            'description_en' => 'Create violation categories. Add student violations. Create student case studies. Generate violation reports. Send SMS messages to parents about student violations.

            Monitor student behavior and special cases. Record daily notes and recommendations for each student. Create complete behavioral records. Track disciplinary actions and behavior improvement plans. Record social and psychological cases. Generate detailed reports about student violations and cases.'
        ]);

        // 6. إدارة البوابة والاستقبال
        Feature::create([
            'title_ar' => 'إدارة البوابة والاستقبال',
            'title_en' => 'Gate and Reception Management',

            'description_ar' => 'تسجيل الزيارات. إنهاء الزيارات. تقرير الزيارات. تسجيل مدخلات البوابة. استقبال المكالمات. تقارير المكالمات. تقرير مدخلات البوابة.

            إدارة حركة الدخول والخروج داخل المدرسة. تسجيل بيانات الزوار وأولياء الأمور. متابعة مواعيد الزيارات وتصاريح الدخول. حفظ سجل كامل للزوار والمكالمات. إنشاء تقارير يومية وشهرية عن حركة البوابة والاستقبال. تنظيم إجراءات الأمن والسلامة داخل المدرسة.',

            'description_en' => 'Register visits. Complete visits. Generate visit reports. Manage gate entries. Receive calls and generate call reports.

            Manage school entry and exit movements. Record visitor and parent information. Track visit schedules and entry permissions. Maintain complete visitor and call records. Generate daily and monthly gate activity reports. Organize school security and safety procedures.'
        ]);

        // 7. إدارة عيادة المدرسة
        Feature::create([
            'title_ar' => 'إدارة عيادة المدرسة',
            'title_en' => 'School Clinic Management',

            'description_ar' => 'تسجيل العيادات والأطباء والتخصصات والتشخيصات. عمل ملف طبي خاص لكل طالب. إضافة كشف طبي. عمل تقرير بجميع الكشوفات الطبية.

            إدارة الملف الصحي الكامل للطلاب. تسجيل الزيارات الطبية والأدوية والتشخيصات. متابعة الحالات الطارئة داخل المدرسة. إدارة بيانات الأطباء والممرضين والمستلزمات الطبية. تسجيل التطعيمات والحالات المرضية المزمنة. إنشاء تقارير صحية تفصيلية لكل طالب.',

            'description_en' => 'Register clinics, doctors, specialties, and diagnoses. Create medical files for students. Add medical examinations and generate medical reports.

            Manage complete student health records. Record medical visits, medications, and diagnoses. Handle emergency cases inside the school. Manage doctors, nurses, and medical supplies. Record vaccinations and chronic diseases. Generate detailed health reports for each student.'
        ]);

        // 8. إدارة المكتبات
        Feature::create([
            'title_ar' => 'إدارة المكتبات',
            'title_en' => 'Library Management',

            'description_ar' => 'تحديد أقسام المكتبة. وضع إعدادات المكتبة. إضافة كتاب يدوياً. عمل استعارة للكتب وإعادتها. عمل تقارير متعددة مثل الكتب المستعارة التي لم ترجع بعد وعرض تفاصيل الكتاب والكتب المستهلكة خلال فترة. عمل إهلاك للكتب. تقرير الكتب المفقودة. تقرير تاريخ الاستعارة لكل طالب. عمل بحث بالمكتبة. جرد المخزن بالباركود.

            إدارة جميع الكتب والمراجع داخل المدرسة. تصنيف الكتب حسب الأقسام والمراحل التعليمية. تسجيل بيانات المؤلفين والناشرين. متابعة حركة استعارة وإرجاع الكتب للطلاب والمعلمين. استخدام الباركود في البحث والجرد. إنشاء تقارير عن الكتب الأكثر استخداماً والكتب المفقودة والمتأخرة. متابعة حالة الكتب وإدارة مخزون المكتبة.',

            'description_en' => 'Define library sections. Configure library settings. Add books manually. Manage book borrowing and returning. Generate reports for overdue books, book details, consumed books, damaged books, lost books, borrowing history, library search, and barcode inventory.

            Manage all school books and references. Categorize books by sections and educational levels. Store author and publisher information. Track borrowing and returning operations for students and teachers. Use barcode technology for searching and inventory. Generate reports for popular, lost, and overdue books. Monitor book conditions and library inventory.'
        ]);

        // 9. إدارة الموارد البشرية
        Feature::create([
            'title_ar' => 'إدارة الموارد البشرية',
            'title_en' => 'Human Resources Management',

            'description_ar' => 'إدارة ملفات الموظفين والمعلمين الوظيفية والشخصية. متابعة الحضور والغياب والإجازات عبر أنظمة البصمة، وتنظيم وتقييم الأداء والمكافآت والجزاءات.

            حساب وتجهيز مسيرات الرواتب البدلات والاستقطاعات الشاملة، متابعة العقود وثائق التأمين والشهادات، وإصدار التقارير الهيكلية الشاملة للكادر التعليمي والإداري.',

            'description_en' => 'Manage employee and teacher personal/professional profiles. Track attendance, absences, and leaves via biometric integration. Evaluate staff performance and bonuses.

            Process payrolls, allowances, and deductions. Track employment contracts, visas, and insurance, while generating administrative and manpower reports.'
        ]);

        // 10. إدارة الكنترول المدرسي
        Feature::create([
            'title_ar' => 'إدارة الكنترول المدرسي',
            'title_en' => 'School Examination Control',

            'description_ar' => 'إعداد لجان الامتحانات وتوزيع أرقام الجلوس وأكواد الطلاب. رصد الدرجات للاختبارات النصفية والنهائية وتصحيح الاختبارات الشفهية والتحريرية.

            حساب التقديرات والمعدلات، تطبيق قواعد الرأفة والترفيع، طباعة كشوف الدرجات والشهادات الرسمية، وإصدار تقارير تحليل النتائج والإحصائيات لكل فصل ومادة.',

            'description_en' => 'Set up examination committees, seating numbers, and student codes. Record mid-term and final exam marks for written and oral examinations.

            Calculate GPAs, handle grading boundaries, print official transcripts and report cards, and generate performance analytics per class and subject.'
        ]);

        // 11. إدارة المخازن
        Feature::create([
            'title_ar' => 'إدارة المخازن',
            'title_en' => 'Inventory Management',

            'description_ar' => 'إدارة المخازن والأصناف والكتب والأزيار المدرسية. متابعة حركة الوارد والمصروف، إجراء عمليات الجرد الدوري والسنوي بالباركود وتحديد حد الطلب للمحتويات.

            إصدار أذون الإضافة والصرف، ربط المخزن بالمسؤولين والجهات المستلمة، وتقييم حركة المخزون من خلال تقارير النواقص والهوالك والعهدة.',

            'description_en' => 'Manage inventory, stock items, textbooks, and school uniforms. Track stock inbound/outbound movements, perform barcode counts, and set reorder levels.

            Issue stock adjustment and disbursement notes, assign responsibilities, and analyze inventory performance via shortage, damaged, and stock balance reports.'
        ]);

        // 12. جدول الحصص المدرسي
        Feature::create([
            'title_ar' => 'جدول الحصص المدرسي',
            'title_en' => 'School Timetable Management',

            'description_ar' => 'إعداد وتقسيم الجدول المدرسي تلقائياً أو يدوياً. توزيع الحصص الدراسية على المعلمين والفصول بناءً على النصاب المعتمد وتجنب التعارضات.

            إدارة حصص الانتظار وتغطية الغيابات الطارئة للمعلمين، طباعة الجداول الفردية للمدرسين والجداول العامة للفصول والمراحل، وإشعار المعلمين بالتغييرات.',

            'description_en' => 'Generate and organize school timetables automatically or manually. Assign subject periods to teachers and classes balancing workloads and avoiding conflicts.

            Manage teacher substitution and cover classes, print individual timetables and class schedules, and notify staff of schedule adjustments.'
        ]);

        // 13. إدارة الحافلات
        Feature::create([
            'title_ar' => 'إدارة الحافلات',
            'title_en' => 'School Bus & Transport Management',

            'description_ar' => 'إدارة أسطول الحافلات المدرسية والسائقين والمشرفين. تحديد الخطوط والمناطق الجغرافية وتسكين الطلاب على الحافلات حسب المواعيد والعناوين.

            متابعة صيانة الحافلات، الوقود، والتراخيص، إضافة إلى متابعة صعود ونزول الطلاب مع إمكانية التتبع وإرسال تنبيهات لحظية لأولياء الأمور لتأمين سلامة الرحلة.',

            'description_en' => 'Manage bus fleets, drivers, and supervisors. Map bus routes and zones, assigning students based on location and pickup schedules.

            Track vehicle maintenance, fuel expenses, and licensing, as well as student pickup/drop-off logs with real-time notifications for parents.'
        ]);
    }
}