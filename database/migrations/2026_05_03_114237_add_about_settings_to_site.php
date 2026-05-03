<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('site.about_title', [
            'ar' => 'نُحوّل تعقيدات الأعمال إلى فرص نمو واضحة',
            'en' => 'We transform business complexities into clear growth opportunities',
        ]);
        
        $this->migrator->add('site.about_description', [
            'ar' => 'شركة اتحاد الرائدة لإدارة المرافق هي شركة متخصصة في تقديم حلول متكاملة لإدارة وتشغيل وصيانة المرافق، تساعد الشركات والمؤسسات على تحقيق أعلى كفاءة تشغيلية مع تقليل التكاليف وضمان استمرارية العمل.',
            'en' => 'Etihad Al-Raeda Facility Management is a specialized company providing integrated solutions for the management, operation, and maintenance of facilities, helping companies and institutions achieve the highest operational efficiency while reducing costs and ensuring business continuity.',
        ]);
        
        $this->migrator->add('site.about_highlights', [
            'ar' => [
                'منهجية مثبتة مبنية على معايير PMI و ISO',
                'خبراء مصنّفون في كل قطاع رئيسي',
                'تقارير أداء شهرية ولوحات متابعة مباشرة',
                'نموذج تسعير شفاف وقابل للتخصيص'
            ],
            'en' => [
                'Proven methodology based on PMI and ISO standards',
                'Classified experts in every major sector',
                'Monthly performance reports and live dashboards',
                'Transparent and customizable pricing model'
            ],
        ]);
    }
};
