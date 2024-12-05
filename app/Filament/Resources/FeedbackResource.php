<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FeedbackResource\Pages;
use App\Modules\Tool\Models\Feedback\Feedback;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FeedbackResource extends Resource
{
    protected static ?string $model = Feedback::class;

    protected static ?string $slug = 'feedback';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Обратная связь ';
    protected static ?string $modelLabel = 'Обратная связь ';
    protected static ?string $navigationGroup = 'Обратная связь ';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Обращение')
                    ->disabled()
                    ->required(),

                TextInput::make('phone')
                    ->label('Телефон')
                    ->disabled()
                    ->required(),

                TextInput::make('time')
                    ->label('Время')
                    ->disabled()
                    ->required(),

                DateTimePicker::make('created_at')
                    ->disabled()
                    ->label('Дата обращения'),
                TextInput::make('url')
                    ->label('Адрес страницы')
                    ->helperText('Адрес страницы, с которого была отправлена заявка.')
                    ->disabled()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Обращение'),

                TextColumn::make('phone')
                    ->label('Телефон'),

                TextColumn::make('time')
                    ->label('Время'),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFeedbacks::route('/'),
            'create' => Pages\CreateFeedback::route('/create'),
            'edit' => Pages\EditFeedback::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name'];
    }
}
