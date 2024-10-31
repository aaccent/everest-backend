<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomFieldResource\Pages;
use App\Filament\Resources\CustomFieldResource\RelationManagers;
use App\Modules\Tool\Enum\Filter\CategoryFieldTypeEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomField\CustomFieldAnswer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CustomFieldResource extends Resource
{
    protected static ?string $model = CustomField::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Основные фильтры ';
    protected static ?string $modelLabel = 'Основные фильтры ';
    protected static ?string $navigationGroup = 'Фильтры';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('category_field_id')
                    ->label('ID категории поля')
                    ->options([
                        CategoryFieldTypeEnum::MAIN->value => CategoryFieldTypeEnum::MAIN->getLabel(),
                        CategoryFieldTypeEnum::FLAT->value => CategoryFieldTypeEnum::FLAT->getLabel(),
                        CategoryFieldTypeEnum::PLOT->value => CategoryFieldTypeEnum::PLOT->getLabel(),
                        CategoryFieldTypeEnum::HOUSE->value => CategoryFieldTypeEnum::HOUSE->getLabel(),
                        CategoryFieldTypeEnum::COMMUNICATION->value => CategoryFieldTypeEnum::COMMUNICATION->getLabel(),
                        CategoryFieldTypeEnum::YARD->value => CategoryFieldTypeEnum::YARD->getLabel(),
                    ])
                    ->required(),
                Forms\Components\Select::make('field_type')
                    ->label('Тип поля')
                    ->options([
                        CustomFieldTypeEnum::TEXT->value => CustomFieldTypeEnum::TEXT->getLabel(),
                        CustomFieldTypeEnum::LIST->value => CustomFieldTypeEnum::LIST->getLabel(),
                        CustomFieldTypeEnum::MULTILIST->value => CustomFieldTypeEnum::MULTILIST->getLabel(),
                        CustomFieldTypeEnum::TOGGLE->value => CustomFieldTypeEnum::TOGGLE->getLabel(),
                        CustomFieldTypeEnum::RANGE->value => CustomFieldTypeEnum::RANGE->getLabel(),
                        CustomFieldTypeEnum::INLINE_MULTILIST->value => CustomFieldTypeEnum::INLINE_MULTILIST->getLabel(),
                    ])
                    ->required(),
                Forms\Components\Select::make('instance_type')
                    ->label('Тип экземпляра')
                    ->options([
                        CustomFieldInstanceEnum::OBJECT->value => CustomFieldInstanceEnum::OBJECT->getLabel(),
                        CustomFieldInstanceEnum::COMPLEX->value => CustomFieldInstanceEnum::COMPLEX->getLabel(),
                    ])
                    ->required(),
                Forms\Components\Toggle::make('is_main')
                    ->label('Основной')
                    ->default(false),
                Forms\Components\Select::make('prefix')
                    ->label('Префикс')
                    ->options([
                        '' => 'Без префикса',
                        '₽' => '₽',
                        'м²' => 'м²',
                        'км' => 'км',
                    ])
                    ->nullable()
                    ->placeholder('Выберите префикс'),
                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->nullable(),
                Forms\Components\Select::make('custom_field_answer_id')
                    ->label('Значение ответа')
                    ->options(function (callable $get) {
                        $customFieldId = $get('id');
                        return CustomFieldAnswer::where('custom_field_id', $customFieldId)
                            ->orderBy('id')
                            ->pluck('answer', 'id')
                            ->toArray();
                    })
                    ->nullable()
                    ->placeholder('Выберите значение ответа'),
                Forms\Components\Repeater::make('answers')
                    ->label('Значения')
                    ->schema([
                        Forms\Components\TextInput::make('answer')
                            ->label('Значение')
                            ->required(),
                        Forms\Components\Hidden::make('id'),  // Добавляем скрытое поле для ID
                    ])
                    ->reorderableWithButtons()
                    ->defaultItems(1)
                    ->saveRelationshipsUsing(function ($component, $state, $record) {
                        if (isset($state['deleted'])) {
                            foreach ($state['deleted'] as $deletedId) {
                                CustomFieldAnswer::where('id', $deletedId)->delete();
                            }
                        }
                        foreach ($state as $item) {
                            if (isset($item['id']) && $item['id']) {
                                CustomFieldAnswer::where('id', $item['id'])
                                    ->update(['answer' => $item['answer']]);
                            } else {
                                CustomFieldAnswer::create([
                                    'custom_field_id' => $record->id,
                                    'answer' => $item['answer'],
                                ]);
                            }
                        }
                    })
                    ->default(function ($record) {
                        if (!$record || !$record->id) {
                            return [];
                        }
                        return CustomFieldAnswer::where('custom_field_id', $record->id)
                            ->get()
                            ->map(function ($answer) {
                                return [
                                    'answer' => $answer->answer,
                                    'id' => $answer->id,
                                ];
                            })
                            ->toArray();
                    }),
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
                Tables\Columns\CheckboxColumn::make('is_main')
                    ->label('Основной'),

            ])
            ->filters([
                Tables\Filters\Filter::make('is_main')->toggle(),
                SelectFilter::make('category_field_id')->multiple()->options([
                    CategoryFieldTypeEnum::getOptions()
                ]),
                SelectFilter::make('field_type')->multiple()->options([
                    CustomFieldTypeEnum::getOptions()
                ]),
                SelectFilter::make('field_type')->multiple()->options([
                    CustomFieldInstanceEnum::getOptions()
                ]),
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
