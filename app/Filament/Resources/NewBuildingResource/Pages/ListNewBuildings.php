<?php

namespace App\Filament\Resources\NewBuildingResource\Pages;

use App\Filament\Resources\NewBuildingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNewBuildings extends ListRecords
{
    protected static string $resource = NewBuildingResource::class;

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
