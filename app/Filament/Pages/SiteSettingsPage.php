<?php

namespace App\Filament\Pages;

use App\Settings\SiteSettings;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\KeyValue;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Schema;

class SiteSettingsPage extends SettingsPage
{
    protected static string $settings = SiteSettings::class;

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-cog-6-tooth';
    }

    public static function getNavigationGroup(): string
    {
        return 'الإعدادات';
    }

    public function getTitle(): string
    {
        return 'إعدادات الموقع';
    }

    public static function getNavigationLabel(): string
    {
        return 'إعدادات الموقع';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Settings')
                    ->tabs([
                        Tabs\Tab::make('الهوية والتواصل')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('site_name')
                                        ->label('اسم الموقع')
                                        ->required(),
                                    TextInput::make('site_tagline')
                                        ->label('الشعار النصي (Tagline)'),
                                    TextInput::make('site_phone')
                                        ->label('رقم الهاتف')
                                        ->tel(),
                                    TextInput::make('site_email')
                                        ->label('البريد الإلكتروني')
                                        ->email(),
                                    TextInput::make('site_address')
                                        ->label('العنوان')
                                        ->columnSpanFull(),
                                ]),
                                Section::make('الشعار والهوية البصرية')
                                    ->schema([
                                        FileUpload::make('logo')
                                            ->label('الشعار (Logo)')
                                            ->image()
                                            ->disk('public')
                                            ->directory('settings')
                                            ->imagePreviewHeight('80'),
                                    ]),
                            ]),

                        Tabs\Tab::make('القسم الرئيسي (Hero)')
                            ->schema([
                                Section::make('العنوان الرئيسي - يدعم العربية والإنجليزية')
                                    ->schema([
                                        KeyValue::make('hero_title')
                                            ->label('العنوان الرئيسي (ar/en)')
                                            ->keyLabel('اللغة')
                                            ->valueLabel('النص')
                                            ->addActionLabel('إضافة لغة')
                                            ->columnSpanFull(),
                                        KeyValue::make('hero_subtitle')
                                            ->label('النص الفرعي (ar/en)')
                                            ->keyLabel('اللغة')
                                            ->valueLabel('النص')
                                            ->addActionLabel('إضافة لغة')
                                            ->columnSpanFull(),
                                    ]),
                                Section::make('المظهر')
                                    ->schema([
                                        ColorPicker::make('primary_font_color')
                                            ->label('لون الخط الأساسي'),
                                        FileUpload::make('hero_bg_image')
                                            ->label('صورة خلفية القسم الرئيسي (اختياري)')
                                            ->helperText('إذا تركت فارغاً، سيتم استخدام الفيديو الافتراضي')
                                            ->image()
                                            ->disk('public')
                                            ->directory('settings'),
                                    ]),
                            ]),

                        Tabs\Tab::make('عن الشركة (About)')
                            ->schema([
                                Section::make('محتوى قسم من نحن - يدعم العربية والإنجليزية')
                                    ->schema([
                                        KeyValue::make('about_title')
                                            ->label('العنوان (ar/en)')
                                            ->keyLabel('اللغة')
                                            ->valueLabel('النص')
                                            ->columnSpanFull(),
                                        KeyValue::make('about_description')
                                            ->label('الوصف (ar/en)')
                                            ->keyLabel('اللغة')
                                            ->valueLabel('النص')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tabs\Tab::make('الروابط الاجتماعية')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('facebook_url')
                                        ->label('Facebook')
                                        ->url()
                                        ->prefix('https://'),
                                    TextInput::make('twitter_url')
                                        ->label('X (Twitter)')
                                        ->url()
                                        ->prefix('https://'),
                                    TextInput::make('instagram_url')
                                        ->label('Instagram')
                                        ->url()
                                        ->prefix('https://'),
                                    TextInput::make('linkedin_url')
                                        ->label('LinkedIn')
                                        ->url()
                                        ->prefix('https://'),
                                    TextInput::make('youtube_url')
                                        ->label('YouTube')
                                        ->url()
                                        ->prefix('https://'),
                                ]),
                            ]),

                        Tabs\Tab::make('متقدم')
                            ->schema([
                                Toggle::make('maintenance_mode')
                                    ->label('وضع الصيانة')
                                    ->helperText('تفعيل هذا الخيار سيجعل الموقع غير متاح للزوار مؤقتاً'),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
