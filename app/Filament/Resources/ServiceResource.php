<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Schemas\Schema;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    public static function getNavigationIcon(): string { return 'heroicon-o-wrench-screwdriver'; }
    public static function getNavigationGroup(): string { return 'المحتوى'; }
    public static function getModelLabel(): string { return 'خدمة'; }
    public static function getPluralModelLabel(): string { return 'الخدمات'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('المحتوى الثنائي اللغة')->schema([
                TextInput::make('title.ar')->label('العنوان (عربي)')->required(),
                TextInput::make('title.en')->label('Title (English)')->required(),
            ])->columns(2),

            Section::make('الخدمات الفرعية (Tags)')->schema([
                Repeater::make('tags.ar')->label('الخدمات الفرعية (عربي)')
                    ->simple(TextInput::make('tag')->label(''))->addActionLabel('إضافة خدمة فرعية'),
                Repeater::make('tags.en')->label('Sub-services (English)')
                    ->simple(TextInput::make('tag')->label(''))->addActionLabel('Add sub-service'),
            ])->columns(2),

            Section::make('الإعدادات')->schema([
                TextInput::make('icon')->label('الأيقونة (Heroicon)'),
                TextInput::make('order')->label('الترتيب')->numeric()->default(0),
                Toggle::make('is_active')->label('نشط')->default(true),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title.ar')->label('العنوان')->searchable()->sortable(),
            TextColumn::make('order')->label('الترتيب')->sortable(),
            IconColumn::make('is_active')->label('نشط')->boolean(),
            TextColumn::make('updated_at')->label('آخر تحديث')->dateTime('d/m/Y')->sortable(),
        ])->defaultSort('order')->filters([])->actions([
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit'   => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
