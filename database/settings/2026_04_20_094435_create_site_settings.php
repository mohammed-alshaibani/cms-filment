<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

class CreateSiteSettings extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('site.site_name', 'My Website');
        $this->migrator->add('site.site_tagline', '');
        $this->migrator->add('site.site_email', null);
        $this->migrator->add('site.site_phone', null);
        $this->migrator->add('site.site_address', null);
        $this->migrator->add('site.logo', null);
        $this->migrator->add('site.favicon', null);
        $this->migrator->add('site.facebook_url', null);
        $this->migrator->add('site.twitter_url', null);
        $this->migrator->add('site.instagram_url', null);
        $this->migrator->add('site.linkedin_url', null);
        $this->migrator->add('site.youtube_url', null);
        $this->migrator->add('site.default_meta_title', null);
        $this->migrator->add('site.default_meta_description', null);
        $this->migrator->add('site.maintenance_mode', false);
    }
}
