<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms\Components\DateTimePicker;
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

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    public static function getNavigationIcon(): string { return 'heroicon-o-newspaper'; }
    public static function getNavigationGroup(): string { return 'المحتوى'; }
    public static function getModelLabel(): string { return 'مقال'; }
    public static function getPluralModelLabel(): string { return 'المقالات والمدونة'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('العنوان والمحتوى (عربي)')->schema([
                TextInput::make('title.ar')->label('العنوان بالعربية')->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                RichEditor::make('content.ar')->label('المحتوى بالعربية')->columnSpanFull(),
                TextInput::make('seo_description.ar')->label('وصف SEO (عربي)'),
            ])->columns(2),

            Section::make('Title & Content (English)')->schema([
                TextInput::make('title.en')->label('Title (English)'),
                RichEditor::make('content.en')->label('Content (English)')->columnSpanFull(),
                TextInput::make('seo_description.en')->label('SEO Description (English)'),
            ])->columns(2),

            Section::make('النشر والصورة')->schema([
                TextInput::make('slug')->label('Slug (URL)')->required()->unique(ignoreRecord: true),
                DateTimePicker::make('published_at')->label('تاريخ النشر'),
                Toggle::make('is_published')->label('منشور')->default(false),
                FileUpload::make('image')->label('صورة المقال')->image()->disk('public')->directory('posts')->columnSpanFull(),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            ImageColumn::make('image')->label('الصورة')->circular(),
            TextColumn::make('title.ar')->label('العنوان')->searchable()->limit(40),
            IconColumn::make('is_published')->label('منشور')->boolean(),
            TextColumn::make('published_at')->label('تاريخ النشر')->dateTime('d/m/Y')->sortable(),
        ])->defaultSort('published_at', 'desc')->filters([])->actions([
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit'   => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
