<?php

namespace App\Filament\Resources\NewBuildingObjectResource\Pages;

use App\Filament\Resources\ObjectModelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNewBuildingObjects extends ListRecords
{
    protected static string $resource = ObjectModelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getBreadcrumb(): string
    {
        return '';
    }
}
