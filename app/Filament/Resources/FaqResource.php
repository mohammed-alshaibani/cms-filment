<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages;
use App\Models\Faq;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Schemas\Schema;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    public static function getNavigationIcon(): string { return 'heroicon-o-question-mark-circle'; }
    public static function getNavigationGroup(): string { return 'المحتوى'; }
    public static function getModelLabel(): string { return 'سؤال شائع'; }
    public static function getPluralModelLabel(): string { return 'الأسئلة الشائعة'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('السؤال')->schema([
                TextInput::make('question.ar')->label('السؤال (عربي)')->required(),
                TextInput::make('question.en')->label('Question (English)')->required(),
            ])->columns(2),

            Section::make('الإجابة')->schema([
                Textarea::make('answer.ar')->label('الإجابة (عربي)')->required()->rows(4),
                Textarea::make('answer.en')->label('Answer (English)')->required()->rows(4),
            ])->columns(2),

            Section::make('الإعدادات')->schema([
                TextInput::make('category')->label('الفئة'),
                TextInput::make('sort_order')->label('الترتيب')->numeric()->default(0),
                Toggle::make('is_visible')->label('مرئي')->default(true),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('question.ar')->label('السؤال')->searchable()->limit(50),
            TextColumn::make('category')->label('الفئة')->searchable(),
            TextColumn::make('sort_order')->label('الترتيب')->sortable(),
            IconColumn::make('is_visible')->label('مرئي')->boolean(),
        ])->defaultSort('sort_order')->actions([
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListFaqs::route('/'),
            'create' => Pages\CreateFaq::route('/create'),
            'edit'   => Pages\EditFaq::route('/{record}/edit'),
        ];
    }
}
