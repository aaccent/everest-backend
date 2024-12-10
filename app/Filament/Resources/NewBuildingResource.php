<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryRelationManagerResource\RelationManagers\GalleriesRelationManager;
use App\Filament\Resources\NewBuildingResource\Pages;
use App\Filament\Resources\NewBuildingResource\RelationManagers;
use App\Modules\Catalog\Models\Complex\Complex;
use App\Modules\Filter\Models\CustomField\CustomField;
use App\Modules\Filter\Models\CustomField\CustomFieldAnswer;
use App\Modules\Tool\Models\Tag\Tag;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Log;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class NewBuildingResource extends Resource
{
    protected static ?string $model = Complex::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Жилые комплексы ';
    protected static ?string $modelLabel = 'Жилые комплексы ';
    protected static ?string $navigationGroup = 'Жилые комплексы';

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
                    ->disk('s3')
                    ->image()
                    ->helperText('Небольше 1MB')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/tiff'])
                    ->required()
                    ->maxSize(1024),
                Forms\Components\Textarea::make('description')
                    ->label('Описание')
                    ->required(),
                Forms\Components\TextInput::make('h1')
                    ->label('Заголовок H1')
                    ->nullable(),
                Forms\Components\TextInput::make('address')
                    ->label('Адрес')
                    ->nullable()
                    ->required(),
                Forms\Components\FileUpload::make('developer_logo')
                    ->label('Лого застройщика')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/tiff'])
                    ->disk('s3')
                    ->directory('images')
                    ->visibility('public')
                    ->helperText('Максимальный размер файла — 100 на 100 и небольше 1MB')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/tiff'])
                    ->maxSize(1024)
                    ->rules([
                        'dimensions:max_width=100,max_height=100 ',
                    ])->validationMessages([
                        'dimensions' => 'Размер изображения не должен превышать 100x100.',
                    ])
                    ->image(),
                Forms\Components\FileUpload::make('presentation_link')
                    ->label('Загрузить файл презентации')
                    ->directory('documents')
                    ->disk('s3')
                    ->visibility('public')
                    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                    ->preserveFilenames()
                    ->helperText('Небольше 5MB')
                    ->maxSize(1024 * 5)
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (is_string($state)) {
                            $state = [$state];
                        }

                        if ($state instanceof TemporaryUploadedFile) {
                            $filePath = $state->store('documents', 's3');
                            if ($filePath) {
                                $set('presentation_link', ['/' . $filePath]);
                            } else {
                                Log::error("Не удалось сохранить файл на S3.");
                            }
                        } elseif (is_array($state)) {
                            $set('presentation_link', $state);
                        } else {
                            Log::error("Неверный формат состояния: ожидался массив или объект, получено:", ['state' => $state]);
                        }
                    }),
                Forms\Components\TextInput::make('min_price')
                    ->label('Минимальная цена на квартиру в этом ЖК')
                    ->numeric()
                    ->required()
                    ->step(0.01),
                Forms\Components\Fieldset::make('Координаты')
                    ->schema([
                        Forms\Components\TextInput::make('latitude')
                            ->label('Широта')
                            ->numeric()
                            ->nullable(),

                        Forms\Components\TextInput::make('longitude')
                            ->label('Долгота')
                            ->numeric()
                            ->nullable(),
                    ]),
                Forms\Components\Toggle::make('on_home_page')
                    ->label('На главной странице')
                    ->default(false),
                Forms\Components\DatePicker::make('status')
                    ->label('Статус')
                    ->format('Y-m-d'),

                Forms\Components\Fieldset::make('Галерея проекта')
                    ->schema([
                        Forms\Components\Repeater::make('gallery')
                            ->label('Галерея изображений')
                            ->relationship('gallery')
                            ->schema([
                                Forms\Components\FileUpload::make('image_path')
                                    ->label('Выбрать изображение')
                                    ->disk('s3')
                                    ->directory('images')
                                    ->preserveFilenames()
                                    ->required(false)
                                    ->image()
                                    ->helperText('Небольше 2MB')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/tiff'])
                                    ->maxSize(2048),
                            ])
                            ->addActionLabel('Добавить изображение')
                            ->defaultItems(0)
                            ->deletable(false),
                    ]),
                Forms\Components\Fieldset::make('Характеристики ЖК')
                    ->schema([
                Forms\Components\Fieldset::make('Характеристики ЖК')
                    ->schema([
                Forms\Components\Repeater::make('customFieldsValues')
                    ->label('Характеристики')
                    ->relationship('customFieldsValues')
                    ->schema([
                        Forms\Components\Select::make('custom_field_id')
                            ->label('Характеристика')
                            ->relationship('customField', 'name',)
                            ->options(function () {
                                return CustomField::where('instance_type', 'complex')
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, $set) {
                                $hasAnswers = CustomFieldAnswer::where('custom_field_id', $state)->exists();
                                $set('has_answers', $hasAnswers);
                            })->distinct()->validationMessages([
                                'distinct' => 'Не выбирайте одинаковые значения.',
                            ]),

                        Forms\Components\Select::make('custom_field_answer_id')
                            ->label('Ответ')
                            ->relationship('answer', 'answer')
                            ->required()
                            ->visible(fn ($get) =>  !is_null($get('custom_field_answer_id')) || $get('has_answers'))
                            ->options(function ($get) {
                                $customFieldId = $get('custom_field_id');
                                if ($customFieldId) {
                                    return CustomFieldAnswer::where('custom_field_id', $customFieldId)
                                        ->pluck('answer', 'id')
                                        ->toArray();
                                }
                                return [];
                            }),

                        Forms\Components\TextInput::make('value')
                            ->label('Ответ')
                            ->visible(fn ($get) =>  is_null($get('custom_field_answer_id')) && !$get('has_answers'))
                            ->afterStateHydrated(function ($component, $state) {
                                $component->state(str_replace(['"', "'"], '', $state));
                            })
                            ->required(fn ($get) => !$get('has_answers')),
                    ])
                    ->defaultItems(1)
                    ->columns(1),
                    ]),
                    ]),

                Forms\Components\Fieldset::make('Докуметация ЖК')
                    ->schema([
                        Forms\Components\Repeater::make('documentationProjects')
                            ->label('Документация')
                            ->relationship('documentationProjects')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Название документа')
                                    ->required(),
                                Forms\Components\FileUpload::make('file_path')
                                    ->label('Файл документа')
                                    ->directory('documents')
                                    ->disk('s3')
                                    ->visibility('public')
                                    ->required()
                                    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                                    ->preserveFilenames()
                                    ->helperText('Небольше 5MB')
                                    ->maxSize(1024 * 5)
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        if ($state instanceof TemporaryUploadedFile) {
                                            $filePath = $state->store('documents', 's3');
                                            if ($filePath) {
                                                $set('file_path', ['/' . $filePath]);

                                                $size = $state->getSize();
                                                $format = $state->getClientOriginalExtension();

                                                Log::info('Загружен файл:', [
                                                    'size' => $size,
                                                    'format' => $format
                                                ]);

                                                $set('size', $size);
                                                $set('format', $format);
                                            } else {
                                                Log::error("Не удалось сохранить файл на S3.");
                                            }
                                        } elseif (is_array($state)) {
                                            $set('file_path', $state);
                                        } else {
                                            Log::error("Неверный формат состояния: ожидался массив или объект, получено:", ['state' => $state]);
                                        }
                                    }),
                                Forms\Components\TextInput::make('size')
                                    ->label('Размер файла (байт)')
                                    ->required(),
                                Forms\Components\TextInput::make('format')
                                    ->label('Формат файла')
                                    ->required(),
                                Forms\Components\Toggle::make('is_visible')
                                    ->label('Показать документ')
                                    ->default(true),
                            ])
                            ->defaultItems(1)
                            ->columns(1),
                    ]),
                Forms\Components\Fieldset::make('Ход строительства ЖК')
                    ->schema([
                        Forms\Components\Repeater::make('buildingProgress')
                            ->label('Ход строительства')
                            ->relationship('buildingProgress')
                            ->schema([
                                Forms\Components\FileUpload::make('image_path')
                                    ->label('Изображение')
                                    ->disk('s3')
                                    ->directory('progress-images')
                                    ->preserveFilenames()
                                    ->required()
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->helperText('Небольше 2MB')
                                    ->maxSize(2048),
                                Forms\Components\DatePicker::make('date')
                                    ->label('Дата')
                                    ->required()
                                    ->format('Y-m-d'),
                            ])
                            ->addActionLabel('Добавить изображение')
                            ->defaultItems(0)
                            ->columns(1),
                    ]),

                Forms\Components\Repeater::make('tagsMorph')
                    ->label('Теги')
                    ->relationship('tagsMorph')
                    ->schema([
                        Forms\Components\Select::make('tag_id')
                            ->label('Тег')
                            ->options(Tag::all()->pluck('name', 'id'))
                            ->distinct()->validationMessages([
                                'distinct' => 'Не выбирайте одинаковые значения.',
                            ])
                            ->required(),
                    ])

                    ->columns(1)
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Название ЖК')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('code')
                    ->label('Текстовый Код')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('cod_category')
                    ->label('Код категории')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('main_img')
                    ->label('Главное изображение')
                    ->disk('s3')
                    ->size(100),
                Tables\Columns\IconColumn::make('on_home_page')
                    ->label('На главной ')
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
