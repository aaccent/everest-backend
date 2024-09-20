<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewBuildingObjectResource\Pages;
use App\Filament\Resources\NewBuildingObjectResource\RelationManagers;
use App\Modules\Catalog\Models\Object\ObjectModel;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ObjectModelResource extends Resource
{
    protected static ?string $model = ObjectModel::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                FileUpload::make('galleries')
                    ->label('Галерея')
                    ->multiple() // Позволяет загрузить несколько изображений
                    ->image()    // Указывает, что это изображение
                    ->disk('public')  // Диск, где хранятся файлы
                    ->directory('galleries')  // Директория для загрузки файлов
                    ->getUploadedFileNameForStorageUsing(function ($file) {
                        return (string) str()->uuid() . '.' . $file->getClientOriginalExtension(); // Генерация уникального имени файла
                    })
                    ->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('newBuildings.name')
                    ->label('Жилой Комплекс')
                    ->getStateUsing(function ($record) {
                        return optional($record->newBuildings->first())->name;
                    })
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Название объекта')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('address')
                    ->label('Адрес')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Цена')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => number_format($state, 2) . ' руб.'),

                Tables\Columns\TextColumn::make('custom_field_values.value')
                    ->label('Значение кастомного поля')
//                    ->getStateUsing(function ($record) {
//                        return optional($record->customFieldValues->first())->value ?: null;
//                    })
                    ->sortable()
                    ->searchable(),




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
                ])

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
            'index' => Pages\ListNewBuildingObjects::route('/'),
            'create' => Pages\CreateNewBuildingObject::route('/create'),
            'edit' => Pages\EditNewBuildingObject::route('/{record}/edit'),
        ];
    }
}
