<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnerResource\Pages;
use App\Models\Partner;
use Filament\Forms\Components\FileUpload;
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

class PartnerResource extends Resource
{
    protected static ?string $model = Partner::class;

    public static function getNavigationIcon(): string { return 'heroicon-o-building-office-2'; }
    public static function getNavigationGroup(): string { return 'المحتوى'; }
    public static function getModelLabel(): string { return 'شريك'; }
    public static function getPluralModelLabel(): string { return 'الشركاء والعملاء'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات الشريك')->schema([
                TextInput::make('name')->label('اسم الشريك')->required(),
                TextInput::make('website_url')->label('رابط الموقع')->url(),
                TextInput::make('order')->label('الترتيب')->numeric()->default(0),
                Toggle::make('is_active')->label('نشط')->default(true),
                FileUpload::make('logo')->label('الشعار (Logo)')->image()->disk('public')->directory('partners')
                    ->hint('ننصح بصيغة SVG أو PNG شفافة')->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            ImageColumn::make('logo')->label('الشعار')->height(40),
            TextColumn::make('name')->label('الاسم')->searchable()->sortable(),
            TextColumn::make('website_url')->label('الموقع')->limit(30),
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
            'index'  => Pages\ListPartners::route('/'),
            'create' => Pages\CreatePartner::route('/create'),
            'edit'   => Pages\EditPartner::route('/{record}/edit'),
        ];
    }
}
