<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CompanyVision;

class CompanyVisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyVision::truncate();

        // 1 - Vision
        CompanyVision::create([
            'card_key' => 'vision',
            'icon' => '👁️',
            'title_ar' => 'رؤيتنا المستقبلية',
            'desc_ar' => 'أن نكون المنصة الرقمية الأولى والريادية في تقديم أنظمة إدارة التعلم (LMS) والحلول الذكية للمدارس والمؤسسات التعليمية في الوطن العربي.',
            'footer_ar' => 'الريادة والابتكار المستمر',
            'title_en' => 'Our Vision',
            'desc_en' => 'To be the leading digital platform providing LMS and smart solutions for schools and educational institutions across the Arab world.',
            'footer_en' => 'Leadership & Innovation',
        ]);

        // 2 - Mission
        CompanyVision::create([
            'card_key' => 'mission',
            'icon' => '🎯',
            'title_ar' => 'رسالتنا السامية',
            'desc_ar' => 'تمكين صانعي الأجيال من الإداريين والمعلمين والطلاب وأولياء الأمور من أدوات تقنية متطورة تسهل العملية التعليمية وترفع من كفاءة الأداء الأكاديمي.',
            'footer_ar' => 'تمكين العملية التعليمية',
            'title_en' => 'Our Mission',
            'desc_en' => 'Empowering administrators, teachers, students, and parents with advanced technology that streamlines education and improves academic performance.',
            'footer_en' => 'Empowering Education',
        ]);

        // 3 - Core Values
        CompanyVision::create([
            'card_key' => 'values',
            'icon' => '💎',
            'title_ar' => 'قيمنا الأساسية',
            'desc_ar' => 'الجودة، الأمان التام للبيانات، الابتكار المستمر، والالتزام بتقديم دعم فني احترافي يلبي تطلعات عملائنا على مدار الساعة.',
            'footer_ar' => 'الجودة والأمان والثقة',
            'title_en' => 'Our Core Values',
            'desc_en' => 'Quality, absolute data security, continuous innovation, and a commitment to providing professional support around the clock.',
            'footer_en' => 'Quality, Security & Trust',
        ]);

        // 4 - Innovation
        CompanyVision::create([
            'card_key' => 'innovation',
            'icon' => '💡',
            'title_ar' => 'الابتكار والتطوير',
            'desc_ar' => 'نعمل باستمرار على تطوير حلول تعليمية ذكية ومبتكرة تواكب أحدث التقنيات وتلبي احتياجات المؤسسات التعليمية الحديثة.',
            'footer_ar' => 'حلول ذكية لمستقبل أفضل',
            'title_en' => 'Innovation & Development',
            'desc_en' => 'We continuously develop smart and innovative educational solutions that keep pace with the latest technologies and meet the needs of modern institutions.',
            'footer_en' => 'Smart Solutions for a Better Future',
        ]);

        // 5 - Educational Excellence
        CompanyVision::create([
            'card_key' => 'excellence',
            'icon' => '⭐',
            'title_ar' => 'التميز التعليمي',
            'desc_ar' => 'نسعى إلى رفع جودة العملية التعليمية من خلال أنظمة متكاملة تساعد المدارس على تحقيق أفضل النتائج الأكاديمية والإدارية.',
            'footer_ar' => 'نحو تعليم أكثر تميزًا',
            'title_en' => 'Educational Excellence',
            'desc_en' => 'We aim to improve the quality of education through integrated systems that help schools achieve outstanding academic and administrative results.',
            'footer_en' => 'Towards Better Education',
        ]);

        // 6 - Partnership
        CompanyVision::create([
            'card_key' => 'partnership',
            'icon' => '🤝',
            'title_ar' => 'شراكة من أجل النجاح',
            'desc_ar' => 'نبني علاقات قوية ومستدامة مع المدارس والمؤسسات التعليمية لتحقيق النجاح المشترك وتطوير بيئة تعليمية متكاملة.',
            'footer_ar' => 'شركاء في النجاح والتطور',
            'title_en' => 'Partnership for Success',
            'desc_en' => 'We build strong and sustainable relationships with schools and educational institutions to achieve shared success and create an integrated learning environment.',
            'footer_en' => 'Partners in Success & Growth',
        ]);

        // 7 - Digital Transformation
        CompanyVision::create([
            'card_key' => 'digital_transformation',
            'icon' => '🚀',
            'title_ar' => 'التحول الرقمي',
            'desc_ar' => 'نساعد المؤسسات التعليمية على الانتقال إلى بيئة رقمية متطورة من خلال أنظمة سهلة وآمنة تدعم الإدارة والتعليم الذكي.',
            'footer_ar' => 'مستقبل تعليمي رقمي متكامل',
            'title_en' => 'Digital Transformation',
            'desc_en' => 'We help educational institutions transition to an advanced digital environment through secure and easy-to-use systems that support smart education and management.',
            'footer_en' => 'An Integrated Digital Future',
        ]);

        // 8 - Community Impact
        CompanyVision::create([
            'card_key' => 'community_impact',
            'icon' => '🌍',
            'title_ar' => 'أثرنا المجتمعي',
            'desc_ar' => 'نؤمن بأن التعليم هو أساس بناء المجتمعات، لذلك نعمل على توفير حلول رقمية تساهم في إعداد جيل واعٍ ومبدع وقادر على صناعة المستقبل.',
            'footer_ar' => 'تعليم يصنع مستقبلًا أفضل',
            'title_en' => 'Our Community Impact',
            'desc_en' => 'We believe that education is the foundation of strong communities, so we provide digital solutions that help prepare a creative and capable generation.',
            'footer_en' => 'Education Builds a Better Future',
        ]);
    }
}
