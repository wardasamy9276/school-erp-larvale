<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VisionMissionSeeder extends Seeder
{
    public function run(): void
    {

        $items = [
            [
            
                'image' =>'imge/op1.jpg',
                'title_ar' => 'الرؤية والريادة المؤسسية العالمية المتطورة',
                'title_en' => 'Vision & Advanced Institutional Leadership',
                'description_ar' => 'نسعى جاهدين لتحقيق الريادة المطلقة والتميز المستدام في تقديم خدمات تعليمية متطورة تدمج ببراعة بين الأصالة العريقة والمعاصرة الرقمية الحديثة، لنكون الخيار الأول لكل مؤسسة تعليمية تطمح نحو قمة المجد الأكاديمي والتقني المبتكر وفق أعلى المعايير العالمية المعتمدة.',
                'description_en' => 'Striving for absolute leadership and sustainable excellence in delivering advanced educational services blending heritage with modern technology to be the top choice.',
                'details_ar' => 'تتضمن رؤيتنا الاستراتيجية تحقيق الريادة الشاملة عبر تبني أحدث الممارسات التربوية والتعليمية عالمياً. نحن نؤمن بأن دمج القيم الأصيلة مع التكنولوجيا المعاصرة هو المفتاح الحقيقي لبناء عقول متفتحة ومبتكرة قادرة على قيادة المستقبل. كما نعمل باستمرار على تطوير بيئة رقمية متكاملة وبناء شراكات وثيقة ومستدامة مع كبرى المؤسسات التعليمية الدولية، لضمان مخرجات تعليمية تنافسية تليق بأرقى المعايير العالمية وتواكب متطلبات العصر الحديث بكل كفاءة واقتدار وابتكار مستمر يخدم العملية التعليمية بكافة أركانها وعناصرها البشرية والتقنية لتصنع مستقبلاً واعداً للأجيال القادمة.',
                'details_en' => 'Our strategic vision focuses on achieving comprehensive leadership by adopting global educational practices and developing an integrated digital environment. We bridge traditional values with modern technology to foster innovative minds, building long-term strategic partnerships with international institutions to guarantee competitive educational outcomes that meet the highest global standards.',
                'btn_text_ar' => 'اعرف المزيد',
                'btn_text_en' => 'Learn More',
            ],
            [
            'image' => 'imge/op2.jpg',
                'title_ar' => 'الرسالة والأهداف السامية لتمكين الأجيال',
                'title_en' => 'Mission & Core Goals for Student Empowerment',
                'description_ar' => 'تمكين الطلاب بأحدث المهارات الأكاديمية والحياتية عبر كادر تعليمي استثنائي ومنظومة رقمية ذكية وشاملة تضمن بيئة تفاعلية محفزة على الابتكار والتفكير النقدي المستمر وبناء شخصية قيادية متكاملة قادرة على مواجهة تحديات المستقبل بثقة.',
                'description_en' => 'Empowering students with advanced academic and life skills via an exceptional educational staff and a smart, comprehensive digital ecosystem that fosters critical thinking.',
                'details_ar' => 'نسعى بكل تفانٍ لتمكين أبنائنا الطلاب بالمعرفة العميقة والمهارات اللازمة لمواجهة تحديات المستقبل بثقة. ترتكز رسالتنا على توفير بيئة تعليمية محفزة ومبدعة، وتشجيع التفكير النقدي وحل المشكلات بدلاً من التلقين التقليدي. نهدف إلى تخريج جيل متسلح بالعلم والأخلاق، وقادر على الابتكار والمنافسة في مختلف المجالات العلمية والعملية، مدعوماً برعاية تربوية فائقة وإشراف مباشر من نخبة من المعلمين المتميزين الذين يكرسون جهدهم لبناء شخصية الطالب المتكاملة علمياً ووجدانياً ومجتمعياً.',
                'details_en' => 'We are dedicated to equipping students with deep knowledge and essential life skills to face future challenges with confidence. Our mission centers on providing a stimulating learning environment, encouraging critical thinking, and preparing a competent generation ready to excel academically and practically under the guidance of elite educators.',
                'btn_text_ar' => 'استكشف الرسالة',
                'btn_text_en' => 'Our Mission',
            ],
            [
                'image' => 'imge/op3.jpg',
                'title_ar' => 'التحول الرقمي المتكامل وأنظمة ERP السحابية',
                'title_en' => 'Digital Transformation & Cloud ERP Systems',
                'description_ar' => 'تطبيق أحدث تقنيات إدارة المدارس وأنظمة ERP السحابية المتقدمة لتسهيل جميع العمليات الإدارية والأكاديمية والمالية ورفع جودة التعليم لمستويات غير مسبوقة تضمن أعلى معدلات الكفاءة والسرعة الفائقة في اتخاذ القرارات.',
                'description_en' => 'Implementing cutting-edge school management tech and cloud ERP systems to streamline all daily administrative and academic operations efficiently at unprecedented levels.',
                'details_ar' => 'نحدث نقلة نوعية وجذرية في إدارة المؤسسات التعليمية من خلال منظومة ERP سحابية ومتكاملة وعالية الأمان. يشمل النظام إدارة شؤون الطلاب، الحسابات المالية، الموارد البشرية، الكنترول الإلكتروني، والمكتبات بدقة متناهية. تتيح هذه التقنيات المتقدمة للمديرين والمعلمين وأولياء الأمور متابعة سير العملية التعليمية لحظة بلحظة، مع توفير تقارير إحصائية دقيقة والفورية تساعد الإدارة العليا في اتخاذ القرارات السليمة لرفع مستوى الأداء الأكاديمي والإداري للمدرسة بكل سلاسة واحترافية.',
                'details_en' => 'We revolutionize educational management through a comprehensive cloud ERP suite covering student affairs, accounting, HR, electronic exams, and library tracking. These advanced tools offer real-time reporting and seamless administrative control to support top management in smart decision-making.',
                'btn_text_ar' => 'تفاصيل النظام',
                'btn_text_en' => 'System Details',
            ],
            [
                'image' => 'imge/op4.jpg',
                'title_ar' => 'القيم التربوية والأخلاقية وبناء الشخصية',
                'title_en' => 'Educational Values & Ethical Character Building',
                'description_ar' => 'ترسيخ مبادئ النزاهة والشفافية والابتكار المستمر لخلق بيئة تربوية آمنة، محفزة، وداعمة لكل طالب وطالبة لبناء مستقبل واعد ومشرق يستند إلى ركائز أخلاقية متينة وانتماء وطني حقيقي.',
                'description_en' => 'Instilling integrity, transparency, and continuous innovation to foster a secure, motivating, and creative school environment grounded in strong core values.',
                'details_ar' => 'نؤمن تماماً بأن الأخلاق والقيم النبيلة هي الركيزة الأساسية لأي نجاح حقيقي ومستدام. نعمل بجد على ترسيخ مبادئ النزاهة، الأمانة، والشفافية المطلقة في نفوس الطلاب من خلال الأنشطة المنهجية واللامنهجية المتنوعة. نحرص على بناء بيئة مدرسية آمنة، مشجعة، وداعمة للتنوع والإبداع، مما يساعد الطلاب على بناء شخصيات متوازنة قادرة على التفاعل الإيجابي البناء مع المجتمع وخدمة وطنهم بكل إخلاص، وعي، وانتماء حقيقي.',
                'details_en' => 'We believe ethics and core values are the foundation of true and sustainable success. We actively instill integrity, transparency, and innovation across our curriculum and student activities, ensuring a balanced school community capable of positive social interaction and dedicated national service.',
                'btn_text_ar' => 'قيمنا',
                'btn_text_en' => 'Core Values',
            ],
            [
                'image' => 'imge/op5.jpg',
                'title_ar' => 'الأمان السيبراني المتقدم وحماية البيانات',
                'title_en' => 'Advanced Cybersecurity & Data Privacy Standards',
                'description_ar' => 'توفير أعلى معايير الحماية والأمان السيبراني لبيانات الطلاب والمعلمين وأولياء الأمور بكفاءة تامة وسرية مطلقة تضمن راحة البال الكاملة في بيئة رقمية محمية بالكامل ضد أي اختراقات.',
                'description_en' => 'Providing top-tier cybersecurity standards to protect student, teacher, and parent records efficiently with absolute confidentiality and complete peace of mind.',
                'details_ar' => 'نضع أمن وخصوصية بيانات مستخدمينا على رأس أولوياتنا القصوى التي لا يمكن التنازل عنها. نطبق أحدث بروتوكولات التشفير العالمية وأنظمة الحماية المتطورة ضد الاختراق، مع وضع سياسات صارمة للتحكم في الصلاحيات وضمان سرية المعلومات الحساسة للطلاب وأولياء الأمور والموظفين. تمنحك بنيتنا التحتية الرقمية الآمنة راحة البال الكاملة، مع الالتزام التام بأعلى معايير الحوكمة السيبرانية وحماية المعلومات الشخصية في مختلف القطاعات الحيوية للمدرسة.',
                'details_en' => 'User data security and privacy are our top commitments without compromise. We utilize enterprise-grade encryption protocols, advanced intrusion detection, and strict access policies, guaranteeing absolute confidentiality and peace of mind for families and school staff alike across all institutional digital sectors.',
                'btn_text_ar' => 'معايير الأمان',
                'btn_text_en' => 'Security Standards',
            ],
            [
                'image' => 'imge/op6.jpg',
                'title_ar' => 'منظومة شؤون الطلاب الذكية والشاملة',
                'title_en' => 'Smart Student Affairs Management Ecosystem',
                'description_ar' => 'نظام شامل ومتقدم لقيد الطلاب، متابعة الحضور والغياب يومياً لحظة بلحظة، وإصدار البطاقات الذكية والتقارير الأكاديمية بكل سهولة واحترافية فائقة لضمان تواصل فعال ومستمر مع أولياء الأمور.',
                'description_en' => 'Comprehensive platform for student enrollment, real-time daily attendance tracking, smart IDs, and seamless academic reporting managed with high professionalism.',
                'details_ar' => 'نقدم نظاماً تقنياً متطوراً لإدارة شؤون الطلاب بدءاً من خطوات القبول والتسجيل وحتى التخرج والحصول على الشهادات. يتيح النظام متابعة دقيقة وفورية للحضور والغياب، السجلات الأكاديمية، والتقارير السلوكية والصحية. كما يوفر قنوات تواصل رقمية سلسة ومباشرة بين المدرسة وأولياء الأمور، لضمان إطلاعهم المستمر على مستوى أداء أبنائهم ومشاركتهم الفعالة في رحلتهم التعليمية بكل سهولة ويسر وبدون أي عوائق إدارية.',
                'details_en' => 'Our advanced platform manages student lifecycles from admissions to graduation and certification. It streamlines daily attendance tracking, academic performance metrics, and behavioral reports while offering direct digital communication channels between the school and parents for active educational participation.',
                'btn_text_ar' => 'شؤون الطلاب',
                'btn_text_en' => 'Student Affairs',
            ],
            [
                'image' => 'imge/op7.jpg',
                'title_ar' => 'الإدارة المالية والحسابات والرسوم الدراسية',
                'title_en' => 'Financial Management, Accounts & Fees',
                'description_ar' => 'إدارة مالية متكاملة تشمل تحصيل الرسوم والأقساط، إصدار الفواتير وسندات القبض بدقة متناهية مع تقارير لحظية دقيقة تدعم استقرار ميزانية المؤسسة وتضمن الشفافية المالية التامة.',
                'description_en' => 'Integrated financial management including fee collection, installment tracking, automated invoicing, and instant accurate reporting for robust budgeting.',
                'details_ar' => 'نظام محاسبي احترافي ومصمم خصيصاً لتلبية احتياجات المدارس والمؤسسات التعليمية الكبرى بدقة وحماية كاملة. يتيح إدارة الرسوم الدراسية، الأقساط، المصروفات المختلفة، وإصدار الفواتير وسندات القبض إلكترونياً وبكل شفافية تامة. يدعم النظام تعدد العملات، ويقدم تقارير مالية تفصيلية ولحظية للإدارة، مع إرسال إشعارات تلقائية ومنتظمة لأولياء الأمور بمواعيد الاستحقاق لضمان كفاءة التحصيل المالي واستقرار ميزانية المؤسسة التعليمية على مدار العام.',
                'details_en' => 'An advanced accounting suite tailored specifically for major educational institutions. It handles tuition fees, installments, expenses, and automated invoicing with multi-currency support and real-time financial dashboards, ensuring efficient collection and robust institutional budgeting year-round.',
                'btn_text_ar' => 'الإدارة المالية',
                'btn_text_en' => 'Financial Management',
            ],
            [
               
            

                
                'title_ar' => 'الموارد البشرية وإدارة الكادر التعليمي',
                'title_en' => 'Human Resources & Faculty Administration',
                'description_ar' => 'إدارة شاملة للكادر التعليمي والإداري، متابعة الحضور بالبصمة وإدارة مسيرات الرواتب بمرونة واحترافية عالية تضمن بيئة عمل مستقرة ومحفزة ترفع من كفاءة الأداء الوظيفي العام.',
                'description_en' => 'Comprehensive staff management, attendance tracking via fingerprint, and automated payroll calculations with high flexibility ensuring a stable work environment.',
                'details_ar' => 'نظام موارد بشرية (HR) متكامل يغطي كافة الاحتياجات الإدارية والوظيفية للكادر التعليمي، التدريبي، والإداري بكفاءة تامة. يتضمن النظام إدارة ملفات الموظفين، تتبع الحضور والانحرافات الزمنية، إدارة الإجازات والتقييمات السنوية للأداء، وحساب مسيرات الرواتب بدقة وأتمتة كاملة لا تقبل الخطأ. يمنح النظام الإدارة العليا لوحات تحكم تحليلية متقدمة تساهم في رفع كفاءة الأداء الوظيفي وخلق بيئة عمل محفزة ومستقرة لجميع العاملين بالمؤسسة التعليمية.',
                'details_en' => 'A complete HR management system covering personnel files, leave requests, performance evaluations, and automated payroll calculations. It empowers senior management with analytical dashboards designed to enhance staff performance and maintain a stable, motivating work environment.',
                'btn_text_ar' => 'الموارد البشرية',
                'btn_text_en' => 'Human Resources',
                
            ],
            [
                'image' => 'imge/op9.jpg',
                'title_ar' => 'الكنترول والاختبارات الإلكترونية الذكية',
                'title_en' => 'Smart Control & Electronic Examinations',
                'description_ar' => 'تنظيم شامل للجان الامتحانات، رصد درجات الاختبارات النصفية والنهائية، وتوليد إحصائيات وشهادات التخرج بذكاء وسرعة فائقة.',
                'description_en' => 'Comprehensive organization of examination committees, midterm and final grade monitoring, and smart, fast generation of graduation certificates.',
                'details_ar' => 'يوفر نظام الكنترول الإلكتروني لدينا بيئة آمنة وموثوقة لإدارة كافة أعمال الامتحانات بدقة متناهية. يتولى النظام توزيع أرقام الجلوس، تنظيم اللجان، رصد وتدقيق درجات الاختبارات، وتطبيق قواعد الرأفة والترفيع بشكل آلي. كما يتيح إصدار شهادات التخرج الرسمية وكشوف النتائج مع تقديم تحليلات إحصائية متقدمة تساعد في تقييم مستوى التحصيل الدراسي للطلاب بدقة تامة.',
                'details_en' => 'Our electronic control system provides a secure and reliable environment to manage all examination processes with extreme precision. It handles seat assignments, committee setups, grade monitoring, and automated promotion rules while generating official graduation certificates and advanced analytical reports.',
                'btn_text_ar' => 'نظام الكنترول',
                'btn_text_en' => 'Control System',
            ],
            [
                'image' => 'imge/op10.jpg',
                'title_ar' => 'إدارة الحافلات والأسطول المدرسي بـ GPS',
                'title_en' => 'Bus Fleet Management & GPS Tracking',
                'description_ar' => 'تتبع خطوط السير للحافلات المدرسية لحظياً، تسجيل الصعود والنزول، وإرسال تنبيهات فورية لأولياء الأمور لضمان أقصى درجات الأمان والسلامة.',
                'description_en' => 'Real-time tracking of school bus routes, student boarding monitoring, and instant alerts sent to parents ensuring maximum trip safety.',
                'details_ar' => 'نظام متكامل لإدارة النقل المدرسي وأسطول الحافلات باستخدام تقنيات التتبع الحديثة GPS. يتيح النظام مراقبة خطوط السير لحظة بلحظة، تسجيل صعود ونزول الطلاب باستخدام البطاقات الذكية، وإرسال تنبيهات فورية لأولياء الأمور باقتراب الحافلة أو وصولها بسلام. يضمن هذا النظام توفير أقصى درجات الأمان والاطمئنان للأسرة والمدرسة طوال رحلة الذهاب والعودة.',
                'details_en' => 'An integrated transport management system utilizing modern GPS tracking technologies. It allows real-time route monitoring, student boarding/exiting verification via smart cards, and instant parent alerts upon bus arrival, ensuring maximum safety and peace of mind during commutes.',
                'btn_text_ar' => 'إدارة النقل',
                'btn_text_en' => 'Transport Management',
            ],
        ];

        DB::table('vision_missions')->insert($items);
    }
}