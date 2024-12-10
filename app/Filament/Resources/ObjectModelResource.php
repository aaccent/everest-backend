<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewBuildingObjectResource\RelationManagers;
use App\Filament\Resources\ObjectModelResource\Pages;
use App\Modules\Account\Models\User;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Complex\Complex;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
use App\Modules\Catalog\Models\TypeOfLayout\TypeOfLayout;
use App\Modules\Catalog\Scopes\ActiveObjectStatusScope;
use App\Modules\Filter\Models\CustomField\CustomField;
use App\Modules\Filter\Models\CustomField\CustomFieldAnswer;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ObjectModelResource extends Resource
{
    protected static ?string $model = ObjectModel::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Объекты ';
    protected static ?string $modelLabel = 'Объекты ';
    protected static ?string $navigationGroup = 'Объекты';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Checkbox::make('use_cpmplex_id')
                    ->label('Использовать жилой комплекс')
                    ->default(false)
                    ->reactive(),
                Forms\Components\Select::make('complex_id')
                    ->label('Жилой Комплекс')
                    ->options(Complex::all()->pluck('name', 'id'))
                    ->nullable()
                    ->searchable()
                    ->disabled(fn($get) => !$get('use_cpmplex_id')),
                Forms\Components\TextInput::make('title')
                    ->label('Заголовок объекта')->required(),
                Forms\Components\TextInput::make('name')
                    ->label('Имя объекта'),
                Forms\Components\TextInput::make('address')
                    ->label('Адрес объекта'),
                Forms\Components\TextInput::make('house_number')
                    ->label('Номер дома')
                    ->required(),
                Forms\Components\TextInput::make('seo_url')
                    ->label('Сэо объекта')
                    ->unique(ignoreRecord: true)
                    ->required()
                ,
                Forms\Components\TextInput::make('min_area')
                    ->label('Минимальная площадь')
                    ->helperText('Это поле для отображения минимальной площади у объекта'),
                Forms\Components\Textarea::make('description')
                    ->label('Описание')
                    ->required(),
                Forms\Components\TextInput::make('price')
                    ->label('Цена')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('price_per_metre')
                    ->label('Цена за метр')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('price_discount')
                    ->label('Цена со скидкой')
                    ->numeric(),

                Forms\Components\Select::make('type_object')
                    ->label('Тип объекта')
                    ->options(Type::all()->pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->default(2)
                    ->reactive()
                    ->afterStateUpdated(function ($state, $set) {
                        $type = Type::find($state);
//                        if ($type['seo_url'] == 'new-building') {
//                            $characteristics = CustomField::where('instance_type', 'complex')
//                                ->pluck('name', 'id')
//                                ->toArray();
//                        } else

                        if ($type['seo_url'] == 'house') {
                            $characteristics = CustomField::where('category_field_id', 'house')
                                ->pluck('name', 'id')
                                ->toArray();
                        } elseif ($type['seo_url'] == 'plot') {
                            $characteristics = CustomField::where('category_field_id', 'plot')
                                ->pluck('name', 'id')
                                ->toArray();
                        } else {
                            $characteristics = CustomField::
                            where('category_field_id', '!=', 'plot')
                                ->where('category_field_id', '!=', 'house')
                                ->where('instance_type', '!=', 'complex')
                                ->pluck('name', 'id')
                                ->toArray();
                        }

                        $categories = Category::where('type_id', $state)
                            ->pluck('name', 'id')
                            ->toArray();;


                        $set('characteristics', $characteristics);
                        $set('categories', $categories);
                    }),
                Forms\Components\Select::make('deal_type')
                    ->label('Тип сделки')
                    ->options([
                        'sale' => 'Продажа',
                        'rent' => 'Аренда',
                    ])->required(),
                Forms\Components\Repeater::make('gallery')
                    ->label('Галерея')
                    ->relationship('gallery')
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('Выбрать изображения')
                            ->disk('s3')
                            ->directory('images')
                            ->preserveFilenames()
                            ->helperText('Небольше 1MB')
                            ->maxSize(1024)
                            ->required()
                            ->validationMessages([
                                'required' => 'Пожалуйста, загрузите файл.',
                            ])
                    ])
                    ->createItemButtonLabel('Добавить изображение')
                    ->defaultItems(0)
                    ->disableItemDeletion(false),


                Forms\Components\Checkbox::make('on_home_page')
                    ->label('Показывать на главной странице'),
                Forms\Components\Select::make('categories')
                    ->label('Категории')
                    ->relationship('categories', 'name')
                    ->options(function ($get) {

                        if ($get('type_object')) {
                            return Category::where('type_id', $get('type_object'))
                                ->pluck('name', 'id')
                                ->toArray();
                        }

                        if ($get('categories')) {
                            return $get('categories');
                        } else {
                            return Category::pluck('name', 'id')->toArray();
                        }
                    })
                    ->required(),
                Forms\Components\Select::make('user_id')
                    ->label('Хозяин объекта')
                    ->options(User::all()->pluck('name', 'id')),
                Forms\Components\TextInput::make('latitude')
                    ->label('Широта'),
                Forms\Components\TextInput::make('longitude')
                    ->label('Долгота'),
                Forms\Components\Select::make('status')
                    ->label('Статус')
                    ->options([
                        'moderation' => 'На модерации',
                        'show' => 'Показывать',
                        'hidden' => 'Скрыт',
                    ])
                    ->required(),
                Forms\Components\Select::make('type_of_layout_id')
                    ->label('Тип планировки')
                    ->options(TypeOfLayout::all()->pluck('name', 'id'))
                    ->nullable()
                    ->helperText(
                        'Группируем по характеристикам: комнатность,етраж, отделка и метраж кухни
                             все 1ки 2ки 3ки 4+ метраж от метража 1ки ± 2кв.м? отделка - чистовая или черновая?
                             метраж кухни брать по 1 первому объекту и так же сравнивать ± 2 кв.м')
                    ->searchable(),
                Forms\Components\Repeater::make('customFieldsValues')
                    ->label('Характеристики')
                    ->relationship('customFieldsValues')
                    ->schema([
                        Forms\Components\Select::make('custom_field_id')
                            ->label('Характеристика')
                            ->relationship('customField', 'name')
                            ->options(function ($get) {
                                return $get('../../characteristics') ??
                                    CustomField::
                                    where('category_field_id', '!=', 'plot')
                                        ->where('category_field_id', '!=', 'house')
                                        ->where('instance_type', '!=', 'complex')
                                        ->pluck('name', 'id')
                                        ->toArray();
                            })
                            ->required()
                            ->disabled(fn($record) => $record !== null)
                            ->reactive()
                            ->afterStateUpdated(function ($state, $set) {
                                $hasAnswers = CustomFieldAnswer::where('custom_field_id', $state)->exists();
                                $set('has_answers', $hasAnswers);
                                $set('changed', true);
                            })->distinct()->validationMessages([
                                'distinct' => 'Не выбирайте одинаковые значения.',
                            ]),

                        Forms\Components\Select::make('custom_field_answer_id')
                            ->label('Ответ')
                            ->relationship('answer', 'answer')
                            ->required()
                            ->visible(fn($get) => !is_null($get('custom_field_answer_id')) || $get('has_answers'))
                            ->default(fn($get) => $get('value'))
                            ->reactive()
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
                            ->visible(fn($get) => is_null($get('custom_field_answer_id')) && !$get('has_answers'))
//                            ->required(fn ($get) => !$get('has_answers'))
                            ->required()
                            ->default(fn($get) => $get('value'))
                            ->afterStateHydrated(function ($component, $state) {
                                $component->state(str_replace(['"', "'"], '', $state));
                            })
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(ObjectModel::withoutGlobalScope(ActiveObjectStatusScope::class))
            ->columns([
                Tables\Columns\TextColumn::make('complexes.name')
                    ->label('Жилой Комплекс')
                    ->getStateUsing(function ($record) {
                        return $record->complexes ? $record->complexes->name : null;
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
                    ->formatStateUsing(fn($state) => number_format($state, 2) . ' руб.'),
//                Tables\Columns\TextColumn::make('custom_field_values.value')
//                    ->label('Значение кастомного поля')
//                    ->getStateUsing(function ($record) {
//                        return optional($record->customFieldValues->first())->value ?: null;
//                    })
//                    ->sortable()
//                    ->searchable(),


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
            'index' => Pages\ListObjectModel::route('/'),
            'create' => Pages\CreateObjectModel::route('/create'),
            'edit' => Pages\EditObjectModel::route('/{record}/edit'),
        ];
    }
}
