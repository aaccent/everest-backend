<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ObjectModelResource\Pages;
use App\Modules\Catalog\Models\Object\ObjectModel;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ObjectModelResource extends Resource
{
    protected static ?string $model = ObjectModel::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\TextColumn::make('h1'),
                Tables\Columns\TextColumn::make('seo_url'),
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
            'index' => Pages\ListObjectModels::route('/'),
            'create' => Pages\CreateObjectModel::route('/create'),
            'edit' => Pages\EditObjectModel::route('/{record}/edit'),
        ];
    }
}
