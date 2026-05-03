<?php

namespace Database\Seeders;

use App\Settings\SiteSettings;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = app(SiteSettings::class);

        $settings->site_name      = 'اتحاد الرائدة';
        $settings->site_tagline   = 'شريكك لإدارة المرافق المتكاملة';
        $settings->site_phone     = '+966559659133';
        $settings->site_email     = 'info@etihad.sa';
        $settings->site_address   = 'الرياض – المملكة العربية السعودية';
        $settings->hero_title     = [
            'ar' => 'نحن شريكك المسؤول عن تشغيل منشأتك بالكامل',
            'en' => 'We are your trusted partner for full facility management',
        ];
        $settings->hero_subtitle  = [
            'ar' => 'شركة واحدة تدير كل شيء بكفاءة - نخلصك من تعدد الموردين ونقلل تكاليفك التشغيلية.',
            'en' => 'One company manages everything efficiently - eliminating multiple vendors and reducing your operational costs.',
        ];
        $settings->primary_font_color = '#b7b7b8';
        $settings->maintenance_mode   = false;

        // About Section
        $settings->about_title = [
            'ar' => 'نُحوّل تعقيدات الأعمال إلى فرص نمو واضحة',
            'en' => 'We transform business complexities into clear growth opportunities',
        ];
        $settings->about_description = [
            'ar' => 'اتحاد الرائدة هي شركة تقدم خدمات إدارة مرافق متكاملة تستهدف الشركات التي تواجه تحديات في التشغيل والصيانة وتبحث عن شريك يعتمد عليه لإدارة منشآتها بكفاءة. نحن نحل مشكلات تعدد الموردين وصعوبة التنسيق، وارتفاع التكاليف، وضعف الجودة، لنمنحك راحة البال واستمرارية العمل.',
            'en' => 'Etihad Al-Raeda provides integrated facility management services targeting companies facing operational and maintenance challenges. We solve the problems of multiple vendors, coordination difficulties, high costs, and poor quality, giving you peace of mind and business continuity.',
        ];
        $settings->about_highlights = [
            'ar' => [
                'حلول متكاملة من جهة واحدة (بدل تعدد الموردين)',
                'تنفيذ عملي مبني على تقييم الواقع وليس حلول مؤقتة',
                'التركيز على الاستمرارية وتقليل الأعطال والتكاليف',
                'نخدم: الشركات والمكاتب، المراكز التجارية، المستشفيات، المصانع، والجهات الحكومية'
            ],
            'en' => [
                'Integrated single-source solutions (replacing multiple vendors)',
                'Practical execution based on reality, not temporary fixes',
                'Focus on continuity, fault reduction, and cost savings',
                'We serve: Corporations, Malls, Hospitals, Factories, and Government entities'
            ],
        ];

        $settings->save();

        $this->command->info('✅ Site settings seeded successfully!');
    }
}
