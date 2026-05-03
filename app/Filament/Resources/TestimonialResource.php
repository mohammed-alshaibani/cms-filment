<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms\Components\RichEditor;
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

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    public static function getNavigationIcon(): string { return 'heroicon-o-chat-bubble-bottom-center-text'; }
    public static function getNavigationGroup(): string { return 'المحتوى'; }
    public static function getModelLabel(): string { return 'رأي عميل'; }
    public static function getPluralModelLabel(): string { return 'آراء العملاء'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('المحتوى')->schema([
                TextInput::make('author_name.ar')->label('اسم العميل (عربي)')->required(),
                TextInput::make('author_name.en')->label('Author Name (English)')->required(),
                TextInput::make('role.ar')->label('المنصب (عربي)'),
                TextInput::make('role.en')->label('Role (English)'),
                TextInput::make('company.ar')->label('الشركة (عربي)'),
                TextInput::make('company.en')->label('Company (English)'),
                RichEditor::make('quote.ar')->label('الرأي (عربي)')->required()->columnSpanFull(),
                RichEditor::make('quote.en')->label('Quote (English)')->required()->columnSpanFull(),
            ])->columns(2),

            Section::make('الإعدادات')->schema([
                TextInput::make('author_initials')->label('الأحرف الأولى (مثلاً: أ.ع)'),
                TextInput::make('stars')->label('التقييم')->numeric()->default(5)->minValue(1)->maxValue(5),
                Toggle::make('is_active')->label('نشط')->default(true),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('author_name.ar')->label('العميل')->searchable(),
            TextColumn::make('company.ar')->label('الشركة'),
            TextColumn::make('stars')->label('التقييم')->badge(),
            IconColumn::make('is_active')->label('نشط')->boolean(),
        ])->actions([
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit'   => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
