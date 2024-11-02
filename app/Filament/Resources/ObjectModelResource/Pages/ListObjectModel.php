<?php

namespace App\Filament\Resources\ObjectModelResource\Pages;

use App\Filament\Resources\ObjectModelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListObjectModel extends ListRecords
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
