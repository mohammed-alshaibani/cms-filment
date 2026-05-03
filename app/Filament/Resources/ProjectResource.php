<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    public static function getNavigationIcon(): string { return 'heroicon-o-briefcase'; }
    public static function getNavigationGroup(): string { return 'المحتوى'; }
    public static function getModelLabel(): string { return 'مشروع'; }
    public static function getPluralModelLabel(): string { return 'المشاريع والأعمال'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('المعلومات الأساسية (عربي)')->schema([
                TextInput::make('title.ar')->label('عنوان المشروع (عربي)')->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                TextInput::make('client_name.ar')->label('اسم العميل (عربي)'),
                TextInput::make('sector.ar')->label('القطاع (عربي)'),
                TextInput::make('result_summary.ar')->label('ملخص النتيجة (عربي)'),
                RichEditor::make('full_content.ar')->label('المحتوى الكامل (عربي)')->columnSpanFull(),
            ])->columns(2),

            Section::make('Basic Info (English)')->schema([
                TextInput::make('title.en')->label('Project Title (English)'),
                TextInput::make('client_name.en')->label('Client Name (English)'),
                TextInput::make('sector.en')->label('Sector (English)'),
                TextInput::make('result_summary.en')->label('Result Summary (English)'),
                RichEditor::make('full_content.en')->label('Full Content (English)')->columnSpanFull(),
            ])->columns(2),

            Section::make('الصور والإعدادات')->schema([
                TextInput::make('slug')->label('Slug (URL)')->required()->unique(ignoreRecord: true),
                TextInput::make('order')->label('الترتيب')->numeric()->default(0),
                Toggle::make('is_active')->label('نشط')->default(true),
                FileUpload::make('featured_image')->label('الصورة الرئيسية')->image()->disk('public')->directory('projects')->columnSpanFull(),
                FileUpload::make('gallery')->label('معرض الصور')->image()->multiple()->disk('public')->directory('projects/gallery')->columnSpanFull(),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            ImageColumn::make('featured_image')->label('الصورة'),
            TextColumn::make('title.ar')->label('عنوان المشروع')->searchable()->limit(40),
            TextColumn::make('client_name.ar')->label('العميل')->limit(25),
            TextColumn::make('sector.ar')->label('القطاع')->badge(),
            TextColumn::make('order')->label('الترتيب')->sortable(),
            IconColumn::make('is_active')->label('نشط')->boolean(),
        ])->defaultSort('order')->actions([
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit'   => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
