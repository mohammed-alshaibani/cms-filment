<?php

namespace Database\Seeders;

use App\Models\ProcessStep;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class EtihadContentSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Services ────────────────────────────────────────────────
        $services = [
            [
                'title' => ['ar' => 'إدارة وتشغيل وصيانة المرافق', 'en' => 'Facility Management & Operations'],
                'tags'  => ['ar' => ['صيانة (كهرباء – سباكة – تكييف)', 'تشغيل المرافق', 'نظافة وتشغيل', 'توفير عمالة'], 'en' => ['Maintenance (Electrical, Plumbing, HVAC)', 'Facility Operations', 'Cleaning & Operations', 'Labor Supply']],
                'slug' => 'facility-management', 'icon' => 'heroicon-o-building-office', 'is_active' => true, 'order' => 1,
            ],
            [
                'title' => ['ar' => 'الأنظمة الكهربائية والتقنية', 'en' => 'Electrical & Technical Systems'],
                'tags'  => ['ar' => ['بنية تحتية وشبكات', 'أنظمة اتصالات (PBX / Call Center)', 'تجهيز غرف اجتماعات واستوديوهات', 'شاشات وأنظمة عرض'], 'en' => ['Infrastructure & Networks', 'Telecom Systems (PBX)', 'Meeting Rooms & Studios Setup', 'Displays & Presentation Systems']],
                'slug' => 'electrical-technical-systems', 'icon' => 'heroicon-o-bolt', 'is_active' => true, 'order' => 2,
            ],
            [
                'title' => ['ar' => 'أنظمة الأمن والحلول الذكية', 'en' => 'Security Systems & Smart Solutions'],
                'tags'  => ['ar' => ['كاميرات مراقبة', 'بوابات إلكترونية', 'أنظمة تتبع', 'حلول IoT'], 'en' => ['Surveillance Cameras', 'Electronic Gates', 'Tracking Systems', 'IoT Solutions']],
                'slug' => 'security-smart-solutions', 'icon' => 'heroicon-o-shield-check', 'is_active' => true, 'order' => 3,
            ],
        ];

        foreach ($services as $data) {
            Service::updateOrCreate(['order' => $data['order']], $data);
        }

        // ─── Process Steps ────────────────────────────────────────────
        $steps = [
            ['step_number' => 1, 'title' => ['ar' => 'زيارة الموقع والمعاينة', 'en' => 'Site Visit & Inspection'], 'description' => ['ar' => 'نقوم بزيارة ميدانية لمنشأتك لفهم المتطلبات والوضع الحالي بدقة.', 'en' => 'We conduct a field visit to your facility to precisely understand requirements.']],
            ['step_number' => 2, 'title' => ['ar' => 'تحليل الاحتياجات', 'en' => 'Needs Analysis'], 'description' => ['ar' => 'دراسة شاملة للمتطلبات وتحديد أفضل الحلول التي تضمن الكفاءة والفعالية.', 'en' => 'Comprehensive study of requirements to identify the most efficient solutions.']],
            ['step_number' => 3, 'title' => ['ar' => 'إعداد العرض الفني والمالي', 'en' => 'Technical & Financial Proposal'], 'description' => ['ar' => 'تقديم مقترح متكامل يوضح خطة العمل، التكلفة، والجدول الزمني بوضوح.', 'en' => 'A comprehensive proposal detailing the work plan, cost, and timeline.']],
            ['step_number' => 4, 'title' => ['ar' => 'التنفيذ والتشغيل', 'en' => 'Implementation & Operations'], 'description' => ['ar' => 'البدء الفوري في التنفيذ عبر فريق متخصص مع ضمان الالتزام بأعلى معايير الجودة.', 'en' => 'Immediate execution by a specialized team committed to the highest quality standards.']],
            ['step_number' => 5, 'title' => ['ar' => 'المتابعة والصيانة المستمرة', 'en' => 'Ongoing Follow-up & Maintenance'], 'description' => ['ar' => 'تقديم دعم مستمر وصيانة دورية لضمان استدامة وكفاءة المرافق.', 'en' => 'Continuous support and periodic maintenance to ensure facility sustainability.']],
        ];

        foreach ($steps as $data) {
            ProcessStep::updateOrCreate(['step_number' => $data['step_number']], $data);
        }

        // ─── Testimonials ─────────────────────────────────────────────
        $testimonials = [
            ['quote' => ['ar' => 'اتحاد الرائدة أحدثت فرقاً واضحاً في مستوى الكفاءة التشغيلية لمرافقنا. الفريق احترافي والاستجابة سريعة جداً.', 'en' => 'Etihad Al-Raeda made a clear difference in our facilities operational efficiency. The team is professional and very responsive.'], 'author_name' => ['ar' => 'م. عبدالله الراشد', 'en' => 'Eng. Abdullah Al-Rashid'], 'role' => ['ar' => 'مدير العمليات', 'en' => 'Operations Manager'], 'company' => ['ar' => 'مجموعة الخليج اللوجستية', 'en' => 'Gulf Logistics Group'], 'author_initials' => 'ع.ر', 'stars' => 5, 'is_active' => true],
            ['quote' => ['ar' => 'فريق احترافي ومتفهم لمتطلبات السوق السعودي. أعدّوا لنا خطة تشغيلية متكاملة ساعدتنا في رفع كفاءة المباني بنسبة 40%.', 'en' => 'A professional team that understands the Saudi market. They prepared an integrated operational plan that helped us raise building efficiency by 40%.'], 'author_name' => ['ar' => 'أ. نورة السبيعي', 'en' => 'Nora Al-Subaie'], 'role' => ['ar' => 'رئيس المرافق', 'en' => 'Head of Facilities'], 'company' => ['ar' => 'تراست العقارية', 'en' => 'Trust Real Estate'], 'author_initials' => 'ن.س', 'stars' => 5, 'is_active' => true],
            ['quote' => ['ar' => 'من أفضل قرارات التعاقد التي اتخذناها. الشفافية في التقارير وسرعة الاستجابة في الطوارئ تجعلنا نثق بهم تماماً.', 'en' => 'One of the best contracting decisions we made. Transparency in reporting and quick emergency response gives us full confidence.'], 'author_name' => ['ar' => 'د. فهد العتيبي', 'en' => 'Dr. Fahad Al-Otaibi'], 'role' => ['ar' => 'المدير العام', 'en' => 'General Manager'], 'company' => ['ar' => 'مستشفى الرعاية', 'en' => 'Al-Riaya Hospital'], 'author_initials' => 'ف.ع', 'stars' => 5, 'is_active' => true],
        ];

        foreach ($testimonials as $data) {
            Testimonial::create($data);
        }

        $this->command->info('✅ Etihad content seeded successfully! (Services, Process Steps, Testimonials)');
    }
}
