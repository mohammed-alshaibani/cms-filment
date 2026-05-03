<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Schemas\Schema;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    public static function getNavigationIcon(): string { return 'heroicon-o-document-text'; }
    public static function getNavigationGroup(): string { return 'المحتوى'; }
    public static function getModelLabel(): string { return 'صفحة'; }
    public static function getPluralModelLabel(): string { return 'الصفحات'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('معلومات الصفحة')->schema([
                TextInput::make('title.ar')->label('العنوان (عربي)')->required(),
                TextInput::make('title.en')->label('Title (English)')->required(),
                TextInput::make('slug')->label('Slug')->required()->unique(ignoreRecord: true),
            ])->columns(3),

            Section::make('المحتوى')->schema([
                RichEditor::make('content_blocks.ar')->label('المحتوى (عربي)')->required(),
                RichEditor::make('content_blocks.en')->label('Content (English)')->required(),
            ]),

            Section::make('SEO والإعدادات')->schema([
                TextInput::make('seo_keywords.ar')->label('الكلمات المفتاحية (عربي)'),
                TextInput::make('seo_keywords.en')->label('SEO Keywords (English)'),
                Toggle::make('is_published')->label('منشور')->default(true),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title.ar')->label('العنوان')->searchable()->sortable(),
            TextColumn::make('slug')->label('Slug')->searchable(),
            IconColumn::make('is_published')->label('منشور')->boolean(),
            TextColumn::make('updated_at')->label('آخر تحديث')->dateTime('d/m/Y')->sortable(),
        ])->actions([
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit'   => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
