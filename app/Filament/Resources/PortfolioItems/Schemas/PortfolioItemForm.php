<?php

namespace App\Filament\Resources\PortfolioItems\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use RalphJSmit\Filament\SEO\SEO;
use Filament\Schemas\Schema;

class PortfolioItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Section::make('Project Details')
                        ->schema([
                            TextInput::make('title')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                            TextInput::make('slug')
                                ->required()
                                ->unique(ignoreRecord: true),
                            Textarea::make('short_description')
                                ->rows(3)
                                ->columnSpanFull(),
                            RichEditor::make('description')
                                ->columnSpanFull(),
                        ])->columns(1),

                    Group::make([
                        Section::make('Info')
                            ->schema([
                                TextInput::make('client_name'),
                                DatePicker::make('completion_date'),
                                TextInput::make('project_url')
                                    ->url(),
                                Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload(),
                                Select::make('service_id')
                                    ->relationship('service', 'title')
                                    ->searchable()
                                    ->preload(),
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->default(0),
                                Toggle::make('is_published')
                                    ->label('Published')
                                    ->default(true),
                            ]),

                        Section::make('Gallery')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('gallery')
                                    ->collection('portfolio-gallery')
                                    ->multiple()
                                    ->reorderable(),
                            ]),

                        Section::make('SEO')
                            ->schema([
                                SEO::make(),
                            ]),
                    ])->grow(false),
                ])->from('md')->columnSpanFull(),
            ]);
    }
}
