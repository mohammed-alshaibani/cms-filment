<?php

namespace App\Filament\Pages;

use App\Settings\SiteSettings;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Schema;

class ManageSiteSettings extends SettingsPage
{
    protected static string $settings = SiteSettings::class;

    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-cog-8-tooth';
    }

    public static function getNavigationLabel(): string
    {
        return 'Website Settings';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Configuration';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identity')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('site_name')
                                ->label('Site Name')
                                ->required(),
                            TextInput::make('site_tagline')
                                ->label('Tagline'),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('site_email')
                                ->label('Contact Email')
                                ->email(),
                            TextInput::make('site_phone')
                                ->label('Contact Phone'),
                        ]),
                        Textarea::make('site_address')
                            ->label('Address')
                            ->rows(2),
                    ]),

                Section::make('Default SEO')
                    ->schema([
                        TextInput::make('default_meta_title')
                            ->label('Default Meta Title')
                            ->maxLength(70),
                        Textarea::make('default_meta_description')
                            ->label('Default Meta Description')
                            ->rows(2)
                            ->maxLength(160),
                    ]),

                Section::make('Social Media')
                    ->columns(2)
                    ->schema([
                        TextInput::make('facebook_url')->label('Facebook')->url(),
                        TextInput::make('twitter_url')->label('Twitter / X')->url(),
                        TextInput::make('instagram_url')->label('Instagram')->url(),
                        TextInput::make('linkedin_url')->label('LinkedIn')->url(),
                        TextInput::make('youtube_url')->label('YouTube')->url(),
                    ]),

                Section::make('Features')
                    ->schema([
                        Toggle::make('maintenance_mode')
                            ->label('Maintenance Mode')
                            ->helperText('Enabling this will prevent public access to the site.'),
                    ]),
            ]);
    }
}
