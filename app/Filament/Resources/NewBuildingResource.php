<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewBuildingResource\Pages;
use App\Filament\Resources\NewBuildingResource\RelationManagers;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Tool\Models\CustomField\CustomFieldAnswer;
use App\Modules\Tool\Models\Tag\Tag;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class NewBuildingResource extends Resource
{
    protected static ?string $model = NewBuilding::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Жилые комплексы ';
    protected static ?string $modelLabel = 'Жилые комплексы ';
    protected static ?string $navigationGroup = 'Объекты';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Название')
                    ->rules(['required'])
                    ->maxLength(255),
                Forms\Components\TextInput::make('code')
                    ->label('Код')
                    ->rules(['required'])
                    ->maxLength(255),
                Forms\Components\FileUpload::make('main_img')
                    ->label('Главное изображение')
                    ->directory('images')
                    ->image()
                    ->helperText('Небольше 1MB')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/tiff'])
                    ->maxSize(1024)
                    ->rules(['required']),
                Forms\Components\Textarea::make('description')
                    ->label('Описание')
                    ->rules(['required']),
                Forms\Components\FileUpload::make('developer_logo')
                    ->label('Лого застройщика')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/tiff'])
//                    ->disk('s3')
                    ->directory('images')
//                    ->visibility('public')
                    ->helperText('Максимальный размер файла — 100 на 100 и небольше 1MB')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/tiff'])
                    ->maxSize(1024)
                    ->rules([
                        'dimensions:max_width=100,max_height=100 ',
                    ])->validationMessages([
                        'dimensions' => 'Размер изображения не должен превышать 100x100.',
                    ])
                    ->image(),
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
                Forms\Components\Repeater::make('customFieldsValues')
                ->label('Характеристики')
                    ->relationship('customFieldsValues')
                    ->schema([
                        Forms\Components\Select::make('custom_field_id')
                            ->label('Характеристика')
                            ->relationship('customField', 'name')
                            ->rules(['required'])
                            ->afterStateUpdated(function ($state) {
                                return CustomFieldAnswer::where('custom_field_id', $state)->pluck('answer', 'id')->toArray();
                            }),
                        Forms\Components\Select::make('custom_field_answer_id')
                            ->label('Ответ')
                            ->relationship('answer', 'answer')
                            ->rules(['required']),
                    ]),
                Forms\Components\Repeater::make('documentationProjects')
                    ->label('Документация')
                    ->relationship('documentationProjects')
                    ->schema([
                        Forms\Components\FileUpload::make('link')
                            ->label('Документ')
                            ->directory('documentation_projects')
                            ->rules(['required'])
                            ->acceptedFileTypes(['application/pdf'])
                            ->preserveFilenames()
                            ->getUploadedFileNameForStorageUsing(function ($file) {
                                return $file->getClientOriginalName();
                            })
                            ->afterStateUpdated(function (Component $liveware, $state, $set) {
                                if ($state) {
                                    $filePath = $state;

                                    $sizeInBytes = Storage::disk('s3')->size($filePath);
                                    $sizeInKb = round($sizeInBytes / 1024, 2);
                                    $set('size', $sizeInKb);

                                    $extension = strtoupper(pathinfo($filePath, PATHINFO_EXTENSION));
                                    $set('format', $extension);
                                }
                            }),

                        Forms\Components\Hidden::make('size'),
                        Forms\Components\Hidden::make('format')->default('PDF'),

                        Forms\Components\TextInput::make('title')
                            ->label('Заголовок документации')
                            ->rules(['required']),
                    ])
                    ->createItemButtonLabel('Добавить документ'),

// Скрываем поля для размера и формата
                Forms\Components\Hidden::make('size'),
                Forms\Components\Hidden::make('format')->default('PDF'),
//                Forms\Components\Repeater::make('objects')
//                    ->label('Объекты Жилого Комплекса')
//                    ->relationship('objects')
//                    ->schema([
//                        Forms\Components\TextInput::make('title')
//                            ->label('Заголовок'),
//                        Forms\Components\TextInput::make('name')
//                            ->label('Имя'),
//                        Forms\Components\Repeater::make('custom_field_values')
//                            ->label('Характеристики')
//                            ->relationship('customFieldsValues')
//                            ->schema([
//                                Forms\Components\Select::make('custom_field_id')
//                                    ->label('Характеристика')
//                                    ->relationship('customField', 'name')
//                                    ->required()
//                                    ->afterStateUpdated(function ($state, callable $get) {
//                                        return CustomFieldAnswer::where('custom_field_id', $state)->pluck('answer', 'id')->toArray();;
//                                    }),
//                                Forms\Components\Select::make('custom_field_answer_id')
//                                    ->label('Ответ')
//                                    ->relationship('answer', 'answer')
//                                    ->required(),
//                            ])
//                            ->columns(2)
//                            ->defaultItems(1),
//                    ])
//                    ->columns(2)
//                    ->defaultItems(1),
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
//                Tables\Columns\TextColumn::make('customFieldsValues')
//                    ->label('Характеристики')
//                    ->getStateUsing(function ($record) {
//                        return $record->customFieldsValues
//                            ->filter(function ($customFieldValue) use ($record) {
//                                return $customFieldValue->instance_id === $record->id;
//                            })
//                            ->map(function ($customFieldValue) {
//                                $fieldName = $customFieldValue->customField->name ?? 'N/A';
//                                $answer = $customFieldValue->answer->answer ?? $customFieldValue->value;
//                                return "{$fieldName}: {$answer}";
//                            })
//                            ->implode(', ');
//                    })
//                    ->sortable(),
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
