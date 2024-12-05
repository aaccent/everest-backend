<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TypeOfLayout\Pages;
use App\Filament\Resources\TagResource\RelationManagers;
use App\Filament\Resources\TypeOfLayout\Pages\ListTypeOfLayoutModel;
use App\Modules\Catalog\Models\Complex\Complex;
use App\Modules\Catalog\Models\TypeOfLayout\TypeOfLayout;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms;

class TypeOfLayoutResource extends Resource
{
    protected static ?string $model = TypeOfLayout::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Типы планировок ';
    protected static ?string $modelLabel = 'Типы планировок ';
    protected static ?string $navigationGroup = 'Жилые комплексы';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('new_building_id')
                    ->label('Жилой комплекс')
                    ->options(Complex::all()->pluck('name', 'id'))
                    ->nullable()
                    ->required()
                    ->searchable(),
                Forms\Components\TextInput::make('name')
                    ->label('Название')
                    ->required(),
                Forms\Components\FileUpload::make('layout_path')
                    ->label('Изображение')
                    ->directory('images')
                    ->image()
                    ->disk('s3')
                    ->helperText('Небольше 1MB')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/tiff'])
                    ->required()
                    ->maxSize(1024),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('complexes.name')
                    ->label('Жилой Комплекс')
                    ->getStateUsing(function ($record) {

                        return $record->complex ? $record->complex->name : null;
                    }),
                Tables\Columns\TextColumn::make('name')->label('Тип'),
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


    public static function getPages(): array
    {
        return [

            'index' => Pages\ListTypeOfLayoutModel::route('/'),
            'create' => Pages\CreateTypeOfLayoutModel::route('/create'),
            'edit' => Pages\EditTypeOfLayoutModel::route('/{record}/edit'),
        ];
    }
}
