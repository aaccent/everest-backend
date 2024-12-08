<?php

namespace App\Filament\Resources\TypeOfLayoutResource\Pages;


use App\Filament\Resources\TypeOfLayoutResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;


class EditTypeOfLayoutModel extends EditRecord
{
    protected static string $resource = TypeOfLayoutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function getBreadcrumb(): string
    {
        return 'Редактировать ' . $this->record->name;
    }

    public function getTitle(): string
    {
        return 'Редактировать объект';
    }
}
