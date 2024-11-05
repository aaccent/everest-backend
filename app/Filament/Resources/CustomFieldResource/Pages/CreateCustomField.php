<?php

namespace App\Filament\Resources\CustomFieldResource\Pages;

use App\Filament\Resources\CustomFieldResource;
use App\Filament\Resources\CustomFieldResource\RelationManagers;
use App\Modules\Tool\Enum\Filter\CategoryFieldTypeEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomField extends CreateRecord
{
    protected static string $resource = CustomFieldResource::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('category_field_id')
                    ->label('ID категории поля')
                    ->options(CategoryFieldTypeEnum::class)
                    ->required(),
                Forms\Components\Select::make('field_type')
                    ->label('Тип поля')
                    ->options(CustomFieldTypeEnum::getOptions())
                    ->required(),
                Forms\Components\Select::make('instance_type')
                    ->label('Тип экземпляра')
                    ->options(CustomFieldInstanceEnum::getOptions())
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

            ]);
    }

    public function getBreadcrumb(): string
    {
        return 'Создать фильтр';
    }
}
