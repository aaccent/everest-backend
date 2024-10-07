<?php

namespace App\Filament\Resources\NewBuildingObjectResource\Pages;

use App\Filament\Resources\ObjectModelResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNewBuildingObject extends CreateRecord
{
    protected static string $resource = ObjectModelResource::class;

    public function getBreadcrumb(): string
    {
        return 'Создать объект';
    }
}
