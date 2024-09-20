<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TypeResource\Pages;
use App\Filament\Resources\TypeResource\RelationManagers;
use App\Modules\Catalog\Models\Type\Type;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;

class TypeResource extends Resource
{
    protected static ?string $model = Type::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Типы объектов ';
    protected static ?string $modelLabel = 'Типы объектов ';
    protected static ?string $navigationGroup = 'Типы и Категории объектов';

    protected static ?string $slug = 'types';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('icon_url')
                    ->disk('s3')
                    ->directory('images')
                    ->label('Загрузка иконки')
                    ->visibility('public')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Название'),
                Tables\Columns\TextColumn::make('seo_title')
                    ->label('СЕО'),
                Tables\Columns\TextColumn::make('seo_url')
                    ->label('СЕО URL'),
                Tables\Columns\ImageColumn::make('icon_url')
                    ->label('Иконка')
                    ->getStateUsing(fn($record) => $record->imageUrl),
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
            'index' => Pages\ListTypes::route('/'),
            'edit' => Pages\EditType::route('/{record}/edit'),
        ];
    }
}
