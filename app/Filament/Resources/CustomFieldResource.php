<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomFieldResource\Pages;
use App\Filament\Resources\CustomFieldResource\RelationManagers;
use App\Modules\Tool\Enum\Filter\CategoryFieldTypeEnum;
use App\Modules\Tool\Models\CategoryFields\CategoryField;
use App\Modules\Tool\Models\CustomField\CustomField;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CustomFieldResource extends Resource
{
    protected static ?string $model = CustomField::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Теги Характеристики';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(255),
//                Forms\Components\Select::make('category_field_id')
//                    ->label('ID категории поля')
//                    ->options(CategoryFieldTypeEnum::cases())
//                    ->required(),
                Forms\Components\TextInput::make('field_type')
                    ->label('Тип поля')
                    ->required(),
                Forms\Components\TextInput::make('instance_type')
                    ->label('Тип экземпляра')
                    ->required(),
                Forms\Components\Toggle::make('is_main')
                    ->label('Основной')
                    ->default(false),
                Forms\Components\TextInput::make('prefix')
                    ->label('Префикс')
                    ->nullable(),
                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->nullable(),
                Forms\Components\Repeater::make('value')
                    ->label('Значения')
                    ->schema([
                        Forms\Components\TextInput::make('value')
                            ->label('Значение')
                            ->required(),
                    ])
                    ->reorderableWithButtons('Добавить значение')
                    ->defaultItems(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Название')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('category_field_id')
                    ->label('ID категории поля')
                    ->sortable(),
                Tables\Columns\TextColumn::make('field_type')
                    ->label('Тип поля')
                    ->sortable(),
                Tables\Columns\TextColumn::make('instance_type')
                    ->label('Тип экземпляра')
                    ->sortable(),
                Tables\Columns\BooleanColumn::make('is_main')
                    ->label('Основной'),
                Tables\Columns\TextColumn::make('value')
                    ->label('Значение')
                    ->getStateUsing(function ($record) {
                        $decodedValue = json_decode($record->value, true);
                        return $decodedValue ? implode(', ', $decodedValue['value'] ?? []) : 'Нет данных';
                    }),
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
            'index' => Pages\ListCustomFields::route('/'),
            'create' => Pages\CreateCustomField::route('/create'),
            'edit' => Pages\EditCustomField::route('/{record}/edit'),
        ];
    }
}
