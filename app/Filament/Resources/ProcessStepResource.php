<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProcessStepResource\Pages;
use App\Models\ProcessStep;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Schemas\Schema;

class ProcessStepResource extends Resource
{
    protected static ?string $model = ProcessStep::class;

    public static function getNavigationIcon(): string { return 'heroicon-o-list-bullet'; }
    public static function getNavigationGroup(): string { return 'المحتوى'; }
    public static function getModelLabel(): string { return 'مرحلة عمل'; }
    public static function getPluralModelLabel(): string { return 'مراحل منهجية العمل'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('محتوى المرحلة')->schema([
                TextInput::make('step_number')->label('رقم المرحلة')->numeric()->required(),
                TextInput::make('title.ar')->label('العنوان (عربي)')->required(),
                TextInput::make('title.en')->label('Title (English)')->required(),
                Textarea::make('description.ar')->label('الوصف (عربي)')->required()->columnSpanFull(),
                Textarea::make('description.en')->label('Description (English)')->required()->columnSpanFull(),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('step_number')->label('الرقم')->sortable(),
            TextColumn::make('title.ar')->label('العنوان')->searchable(),
            TextColumn::make('updated_at')->label('آخر تحديث')->dateTime('d/m/Y'),
        ])->defaultSort('step_number')->actions([
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProcessSteps::route('/'),
            'create' => Pages\CreateProcessStep::route('/create'),
            'edit'   => Pages\EditProcessStep::route('/{record}/edit'),
        ];
    }
}
