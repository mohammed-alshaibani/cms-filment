<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use RalphJSmit\Filament\SEO\SEO;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Section::make('Page Content')
                        ->schema([
                            TextInput::make('title')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                            TextInput::make('slug')
                                ->required()
                                ->unique(ignoreRecord: true),
                            Textarea::make('excerpt')
                                ->rows(3)
                                ->columnSpanFull(),
                            Builder::make('content')
                                ->blocks([
                                    Builder\Block::make('text')
                                        ->icon('heroicon-o-document-text')
                                        ->schema([
                                            RichEditor::make('content')
                                                ->label('Text Content')
                                                ->required(),
                                        ]),
                                    Builder\Block::make('image')
                                        ->icon('heroicon-o-image')
                                        ->schema([
                                            SpatieMediaLibraryFileUpload::make('image')
                                                ->collection('page-images')
                                                ->required(),
                                            TextInput::make('alt')
                                                ->label('Alt Text'),
                                        ]),
                                    Builder\Block::make('cta')
                                        ->icon('heroicon-o-megaphone')
                                        ->schema([
                                            TextInput::make('url')
                                                ->label('Button URL')
                                                ->required(),
                                            TextInput::make('label')
                                                ->label('Button Label')
                                                ->required(),
                                        ]),
                                ])
                                ->columnSpanFull(),
                        ])->columns(1),

                    Group::make([
                        Section::make('Metadata')
                            ->schema([
                                Toggle::make('is_visible')
                                    ->label('Visible to public')
                                    ->default(true),
                            ]),

                        Section::make('Featured Image')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('featured_image')
                                    ->collection('featured_image')
                                    ->hiddenLabel(),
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
