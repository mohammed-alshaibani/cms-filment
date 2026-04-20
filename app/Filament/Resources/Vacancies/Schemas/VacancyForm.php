<?php

namespace App\Filament\Resources\Vacancies\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class VacancyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Vacancy Details')
                    ->schema([
                        TextInput::make('title')
                            ->required(),
                        Select::make('type')
                            ->options([
                                'full-time' => 'Full-time',
                                'part-time' => 'Part-time',
                                'contract' => 'Contract',
                                'remote' => 'Remote',
                            ])
                            ->required()
                            ->default('full-time'),
                        TextInput::make('location'),
                        TextInput::make('department'),
                        RichEditor::make('description')
                            ->required()
                            ->columnSpanFull(),
                        RichEditor::make('requirements')
                            ->columnSpanFull(),
                        DatePicker::make('deadline'),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}
