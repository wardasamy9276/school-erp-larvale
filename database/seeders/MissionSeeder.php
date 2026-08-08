<?php

namespace Database\Seeders;

use App\Models\Mission;
use Illuminate\Database\Seeder;

class MissionSeeder extends Seeder
{
    public function run(): void
    {
        Mission::truncate();

        $mission = Mission::create([
            'badge_ar' => 'رسالتنا',
            'badge_en' => 'OUR MISSION',

            'title_ar' =>
                'نُطوّر التعليم ونبني مستقبلًا رقميًا أكثر كفاءة',

            'title_en' =>
                'We Advance Education and Build a More Efficient Digital Future',

            'intro_ar' =>
                'نؤمن بأن التعليم هو أساس بناء المجتمعات وتطوير الأجيال، وأن التكنولوجيا أصبحت شريكًا مهمًا في تقديم تجربة تعليمية أكثر مرونة وتنظيمًا وتفاعلًا. لذلك نعمل على تطوير حلول رقمية متكاملة تساعد المؤسسات التعليمية على إدارة أعمالها اليومية بسهولة، وتدعم جميع أطراف العملية التعليمية في الوصول إلى المعلومات والخدمات من مكان واحد.',

            'intro_en' =>
                'We believe that education is the foundation for building communities and developing future generations. Technology has become an essential partner in creating a more flexible, organized, and engaging learning experience. That is why we develop integrated digital solutions that help educational institutions manage their daily operations with ease.',

            'intro_second_ar' =>
                'لا تقتصر رسالتنا على تقديم نظام لإدارة البيانات والمهام، بل نسعى إلى بناء بيئة تعليمية مترابطة تجمع الإدارة والمعلمين والطلاب وأولياء الأمور داخل منصة واحدة. نهدف إلى تسهيل التواصل، وتحسين المتابعة، وتوفير معلومات واضحة تساعد كل مستخدم على أداء دوره بصورة أفضل.',

            'intro_second_en' =>
                'Our mission goes beyond providing a system for managing data and tasks. We aim to build a connected educational environment that brings administrators, teachers, students, and parents together on one platform.',

            'intro_third_ar' =>
                'ومن خلال الجمع بين سهولة الاستخدام، ودقة البيانات، وسرعة الوصول إلى المعلومات، نساعد المدارس على تقليل الوقت المستهلك في الإجراءات الروتينية، وتوجيه المزيد من الاهتمام نحو تطوير جودة التعليم ودعم نجاح الطلاب.',

            'intro_third_en' =>
                'By combining ease of use, accurate data, and fast access to information, we help schools reduce the time spent on routine procedures and focus more on improving educational quality and supporting student success.',

            'goals_title_ar' =>
                'كيف نحقق رسالتنا؟',

            'goals_title_en' =>
                'How Do We Achieve Our Mission?',

            'impact_badge_ar' =>
                'أثر رسالتنا',

            'impact_badge_en' =>
                'OUR IMPACT',

            'impact_title_ar' =>
                'منصة واحدة لتجربة تعليمية متكاملة',

            'impact_title_en' =>
                'One Platform for an Integrated Educational Experience',

            'impact_paragraph_ar' =>
                'عندما تصبح البيانات منظمة، والتواصل أسرع، والمهام أكثر وضوحًا، تتمكن المدرسة من العمل بكفاءة أكبر. وتنعكس هذه الكفاءة على جميع أطراف العملية التعليمية؛ فالإدارة تحصل على رؤية أوضح، والمعلم يمتلك أدوات أفضل للمتابعة، والطالب يستفيد من تجربة تعليمية أكثر تنظيمًا، وولي الأمر يبقى على اتصال دائم بمستوى أبنائه.',

            'impact_paragraph_en' =>
                'When data is organized, communication is faster, and tasks are clearer, schools can operate more efficiently. This efficiency benefits everyone in the educational process.',

            'vision_badge_ar' =>
                'رؤيتنا للمستقبل',

            'vision_badge_en' =>
                'OUR FUTURE VISION',

            'vision_title_ar' =>
                'تعليم أكثر مرونة وابتكارًا وقربًا من الجميع',

            'vision_title_en' =>
                'Education That Is More Flexible, Innovative, and Accessible',

            'vision_paragraph_ar' =>
                'نتطلع إلى مستقبل تصبح فيه التكنولوجيا وسيلة حقيقية لتمكين المدارس والمعلمين والطلاب، وليس مجرد أداة إضافية. ونواصل تطوير منصتنا لتكون أكثر ذكاءً ومرونة، وقادرة على تلبية احتياجات المؤسسات التعليمية المختلفة ودعم تطورها على المدى الطويل.',

            'vision_paragraph_en' =>
                'We look toward a future where technology becomes a true tool for empowering schools, teachers, and students. We continue developing our platform to be smarter, more flexible, and capable of supporting educational institutions.',

            'closing_ar' =>
                'هدفنا أن نكون شريكًا حقيقيًا لكل مؤسسة تعليمية تسعى إلى مستقبل أكثر تنظيمًا ومرونة وتطورًا، وأن نساهم في بناء بيئة تعليمية تجعل المعرفة أكثر وصولًا، والإدارة أكثر كفاءة، والتعلم أكثر تأثيرًا.',

            'closing_en' =>
                'Our goal is to be a true partner for every educational institution seeking a more organized, flexible, and advanced future, while helping build an educational environment where knowledge is more accessible and learning has a greater impact.',
        ]);

        $mission->goals()->createMany([
            [
                'sort_order' => 1,
                'number' => '01',

                'title_ar' =>
                    'توحيد جميع أطراف العملية التعليمية',

                'title_en' =>
                    'Unify Every Part of the Educational Process',

                'description_ar' =>
                    'نجمع الإدارة والمعلمين والطلاب وأولياء الأمور داخل بيئة رقمية واحدة، بحيث تصبح المعلومات والخدمات الأساسية متاحة بصورة منظمة وسهلة الوصول، مع تعزيز التعاون والتواصل بين جميع المستخدمين.',

                'description_en' =>
                    'We bring administrators, teachers, students, and parents together in one digital environment where essential information and services are organized and easy to access.',
            ],

            [
                'sort_order' => 2,
                'number' => '02',

                'title_ar' =>
                    'تبسيط الإدارة المدرسية اليومية',

                'title_en' =>
                    'Simplify Daily School Management',

                'description_ar' =>
                    'نساعد المؤسسات التعليمية على تنظيم البيانات والمهام والإجراءات اليومية بطريقة أكثر سرعة ودقة، مما يقلل الاعتماد على العمليات اليدوية ويجعل إدارة المدرسة أكثر مرونة وكفاءة.',

                'description_en' =>
                    'We help educational institutions organize data, tasks, and daily procedures more quickly and accurately, reducing manual work and improving efficiency.',
            ],

            [
                'sort_order' => 3,
                'number' => '03',

                'title_ar' =>
                    'تقديم تجربة تعليمية أكثر تفاعلًا',

                'title_en' =>
                    'Create a More Engaging Learning Experience',

                'description_ar' =>
                    'نوفر أدوات رقمية تساعد المعلمين على متابعة الطلاب وإدارة المحتوى والأنشطة التعليمية، كما تمنح الطلاب تجربة أكثر وضوحًا وتفاعلًا وتشجعهم على المشاركة والتعلم المستمر.',

                'description_en' =>
                    'We provide digital tools that help teachers follow student progress, manage educational content, and create a more interactive learning experience.',
            ],

            [
                'sort_order' => 4,
                'number' => '04',

                'title_ar' =>
                    'تحسين التواصل والمتابعة',

                'title_en' =>
                    'Improve Communication and Follow-Up',

                'description_ar' =>
                    'نعمل على توفير قنوات واضحة وسريعة للتواصل بين المدرسة وأولياء الأمور، بما يساعد على متابعة المستوى الأكاديمي والأنشطة والاطلاع على المستجدات في الوقت المناسب.',

                'description_en' =>
                    'We provide clear and fast communication channels between schools and parents, helping them follow academic progress and important updates.',
            ],

            [
                'sort_order' => 5,
                'number' => '05',

                'title_ar' =>
                    'دعم القرارات بالبيانات والتقارير',

                'title_en' =>
                    'Support Decisions with Data and Reports',

                'description_ar' =>
                    'نساعد الإدارة على الوصول إلى بيانات منظمة وتقارير واضحة تسهّل متابعة الأداء واكتشاف نقاط القوة وفرص التحسين، ودعم اتخاذ قرارات أكثر دقة وفاعلية.',

                'description_en' =>
                    'We help school administrators access organized information and clear reports that make it easier to monitor performance and make better decisions.',
            ],

            [
                'sort_order' => 6,
                'number' => '06',

                'title_ar' =>
                    'مواكبة التحول الرقمي في التعليم',

                'title_en' =>
                    'Enable Digital Transformation in Education',

                'description_ar' =>
                    'نقدّم حلولًا حديثة ومرنة قابلة للتطوير، تساعد المؤسسات التعليمية على الاستفادة من التكنولوجيا ومواكبة التغيرات المستقبلية دون تعقيد أو صعوبة في الاستخدام.',

                'description_en' =>
                    'We deliver modern, flexible, and scalable solutions that help educational institutions benefit from technology and adapt to future changes.',
            ],
        ]);
    }
}