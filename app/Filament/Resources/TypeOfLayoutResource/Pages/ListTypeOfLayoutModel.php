<?php

namespace App\Filament\Resources\TypeOfLayoutResource\Pages;


use App\Filament\Resources\TypeOfLayoutResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTypeOfLayoutModel extends ListRecords
{
    protected static string $resource = TypeOfLayoutResource::class;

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
