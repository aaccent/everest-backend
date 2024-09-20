<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewBuildingResource\Pages;
use App\Filament\Resources\NewBuildingResource\RelationManagers;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Tool\Models\Tag\Tag;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NewBuildingResource extends Resource
{
    protected static ?string $model = NewBuilding::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Жилые комплексы';
    protected static ?string $modelLabel = 'Жилые комплексы';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('code')
                    ->label('Код')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('main_img')
                    ->label('Главное изображение')
                    ->directory('images')
                    ->image()
                    ->required(),
                Forms\Components\Textarea::make('description')
                    ->label('Описание')
                    ->required(),
                Forms\Components\FileUpload::make('developer_logo')
                    ->label('Лого застройщика')
                    ->directory('developer_logos')
                    ->image()
                    ->required(),
                Forms\Components\TextInput::make('presentation_link')
                    ->label('Ссылка на презентацию')
                    ->nullable(),
                Forms\Components\Toggle::make('on_home_page')
                    ->label('На главной странице')
                    ->default(false),
                Forms\Components\Select::make('tags')
                    ->label('Теги')
                    ->multiple()
                    ->relationship('tags', 'name')
                    ->preload()
                    ->options(Tag::all()->pluck('name', 'id')->toArray()),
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
                Tables\Columns\TextColumn::make('code')
                    ->label('Код')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('cod_category')
                    ->label('Код категории')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('main_img')
                    ->label('Главное изображение')
                    ->size(100),
                Tables\Columns\IconColumn::make('on_home_page')
                    ->label('На главной')
                    ->boolean(),
                Tables\Columns\TextColumn::make('objects_count')
                    ->label('Количество квартир')
                    ->getStateUsing(function ($record) {
                        return $record->objects()->count();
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
            'index' => Pages\ListNewBuildings::route('/'),
            'create' => Pages\CreateNewBuilding::route('/create'),
            'edit' => Pages\EditNewBuilding::route('/{record}/edit'),
        ];
    }
}
