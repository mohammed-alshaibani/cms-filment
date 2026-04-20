<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Settings\SiteSettings;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = app(SiteSettings::class);

        $settings->site_name = 'My Website';
        $settings->site_tagline = 'Tagline Goes Here';
        $settings->site_email = null;
        $settings->site_phone = null;
        $settings->site_address = null;
        $settings->logo = null;
        $settings->favicon = null;
        $settings->facebook_url = null;
        $settings->twitter_url = null;
        $settings->instagram_url = null;
        $settings->linkedin_url = null;
        $settings->youtube_url = null;
        $settings->default_meta_title = null;
        $settings->default_meta_description = null;
        $settings->maintenance_mode = false;

        $settings->save();
    }
}
