<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SiteSettings extends Settings
{
    // Identity
    public string $site_name;
    public string $site_tagline;
    public ?string $site_email;
    public ?string $site_phone;
    public ?string $site_address;

    // Branding
    public ?string $logo;
    public ?string $favicon;

    // Social Links
    public ?string $facebook_url;
    public ?string $twitter_url;
    public ?string $instagram_url;
    public ?string $linkedin_url;
    public ?string $youtube_url;

    // SEO Defaults
    public ?string $default_meta_title;
    public ?string $default_meta_description;

    // Features
    public bool $maintenance_mode;

    public static function group(): string
    {
        return 'site';
    }
}
