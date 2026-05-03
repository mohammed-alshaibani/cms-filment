<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Schemas\Schema;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    public static function getNavigationIcon(): string { return 'heroicon-o-envelope'; }
    public static function getNavigationGroup(): string { return 'الطلبات والتواصل'; }
    public static function getModelLabel(): string { return 'رسالة'; }
    public static function getPluralModelLabel(): string { return 'رسائل التواصل'; }

    public static function form(Schema $schema): Schema { return $schema->components([]); }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('الاسم')->searchable()->sortable(),
            TextColumn::make('email')->label('البريد')->searchable(),
            TextColumn::make('phone')->label('الهاتف'),
            TextColumn::make('service_requested')->label('الخدمة المطلوبة')->limit(30),
            TextColumn::make('message')->label('الرسالة')->limit(50),
            TextColumn::make('status')->label('الحالة')->badge()
                ->color(fn (string $state): string => match ($state) {
                    'new' => 'danger', 'read' => 'warning', 'replied' => 'success', default => 'gray',
                }),
            TextColumn::make('created_at')->label('تاريخ الاستلام')->dateTime('d/m/Y H:i')->sortable(),
        ])
        ->defaultSort('created_at', 'desc')
        ->filters([SelectFilter::make('status')->label('الحالة')->options(['new'=>'جديد','read'=>'مقروء','replied'=>'تم الرد'])])
        ->actions([
            Actions\Action::make('markRead')->label('تعليم كمقروء')->icon('heroicon-o-eye')->color('warning')
                ->action(fn (ContactMessage $record) => $record->markAsRead())
                ->visible(fn (ContactMessage $record) => $record->status === 'new'),
            Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListContactMessages::route('/')];
    }
}
