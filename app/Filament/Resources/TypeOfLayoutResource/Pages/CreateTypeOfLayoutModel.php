<?php

namespace App\Filament\Resources\TypeOfLayoutResource\Pages;

use App\Filament\Resources\TypeOfLayoutResource;
use Filament\Resources\Pages\CreateRecord;


class CreateTypeOfLayoutModel extends CreateRecord
{
    protected static string $resource = TypeOfLayoutResource::class;

    public function getBreadcrumb(): string
    {
        return 'Создать тип планировки ';
    }

    public function getTitle(): string
    {
        return 'Создать тип планировки ';
    }
}
