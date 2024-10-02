<?php

namespace App\Filament\Resources\NewBuildingObjectResource\Pages;

use App\Filament\Resources\ObjectModelResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNewBuildingObject extends EditRecord
{
    protected static string $resource = ObjectModelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function getBreadcrumb(): string
    {
        return 'Редактировать объект' . $this->record->name;
    }
}
