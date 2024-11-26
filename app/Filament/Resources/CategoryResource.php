<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Modules\Catalog\Models\Category\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Категории объектов ';
    protected static ?string $modelLabel = 'Категории объектов ';
    protected static ?string $navigationGroup = 'Типы и Категории объектов';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('seo_title')
                    ->label('Сэо заголовок')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('seo_url')
                    ->label('Сэо адрес')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('icon_url')
                    ->label('Иконка')
                    ->image()
                    ->disk('s3')
                    ->visibility('publico')
                    ->directory('images')
                    ->helperText('Допустимые форматы: JPEG, PNG, WebP, TIFF, SVG. Максимальный размер файла — 1MB.')
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                        'image/tiff',
                        'image/svg+xml'
                    ])
                    ->maxSize(1024)
                    ->required()
                    ->rules([
                        'dimensions:max_width=100,max_height=100 ',
                    ])->validationMessages([
                        'required' => 'Пожалуйста, загрузите файл.',
                        'dimensions' => 'Размер изображения не должен превышать 100x100.',
                    ]),
                Forms\Components\Select::make('type_id')
                    ->label('Тип')
                    ->relationship('type', 'name')
                    ->required(),
            ]);
    }

    /**
     * @throws \Exception
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Название'),
                Tables\Columns\TextColumn::make('seo_title')->label('Сэо заголовок'),
                Tables\Columns\TextColumn::make('seo_url')->label('Сэо адрес'),
                Tables\Columns\ImageColumn::make('icon_url')
                    ->label('Иконка')
                    ->disk('s3')
                    ->visibility('public')
                    ->getStateUsing(fn($record) => $record->imageUrl),
                Tables\Columns\TextColumn::make('type.name')
                    ->label('Тип'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type_id')
                    ->label('Фильтр по типу')
                    ->relationship('type', 'name'),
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
