<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomFieldAnswerResource\Pages;
use App\Filament\Resources\CustomFieldAnswerResource\RelationManagers;
use App\Modules\Tool\Models\CustomField\CustomFieldAnswer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomFieldAnswerResource extends Resource
{
    protected static ?string $model = CustomFieldAnswer::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Ответы основных фильтров';
    protected static ?string $modelLabel = 'Ответы основных фильтров ';
    protected static ?string $navigationGroup = 'Фильтры';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('custom_field_id')
                    ->label('ID поля')
                    ->relationship('customField', 'name')
                    ->required(),
                Forms\Components\TextInput::make('answer')
                    ->label('Ответ')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('custom_field_id')
                    ->label('Поле')
                    ->getStateUsing(function ($record) {
                        return $record->customField->name;
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('answers')
                    ->label('Варианты ответов')
                    ->getStateUsing(function ($record) {
                        $answers = CustomFieldAnswer::where('custom_field_id', $record->custom_field_id)
                            ->pluck('answer')
                            ->toArray();

                        return implode(', ', $answers);
                    })
                    ->sortable(),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomFieldAnswers::route('/'),
            'create' => Pages\CreateCustomFieldAnswer::route('/create'),
            'edit' => Pages\EditCustomFieldAnswer::route('/{record}/edit'),
        ];
    }
}
