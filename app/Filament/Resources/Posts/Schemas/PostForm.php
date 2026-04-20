<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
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

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Section::make('Post Details')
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
                            RichEditor::make('content')
                                ->required()
                                ->columnSpanFull(),
                        ])->columns(1),

                    Group::make([
                        Section::make('Publishing')
                            ->schema([
                                Select::make('blog_category_id')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                Select::make('author_id')
                                    ->relationship('author', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                DateTimePicker::make('published_at')
                                    ->default(now()),
                                Toggle::make('is_featured')
                                    ->label('Featured Post'),
                            ]),

                        Section::make('Featured Image')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('image')
                                    ->collection('post-images')
                                    ->image(),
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
