<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

class AddHeroSettingsToSite extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('site.hero_title', ['ar' => 'نحن شريكك المسؤول عن تشغيل منشأتك بالكامل', 'en' => 'We are your partner responsible for fully operating your facility']);
        $this->migrator->add('site.hero_subtitle', ['ar' => 'نوفر لك إدارة متكاملة، جودة عالية، واستجابة سريعة لضمان استمرارية عملك بدون تعقيد.', 'en' => 'We provide integrated management, high quality, and fast response.']);
        $this->migrator->add('site.primary_font_color', '#b7b7b8');
        $this->migrator->add('site.hero_bg_image', null);
    }
}
