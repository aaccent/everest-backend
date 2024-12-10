<?php

namespace App\Filament\Resources\NewBuildingResource\Pages;

use App\Filament\Resources\NewBuildingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNewBuilding extends EditRecord
{
    protected static string $resource = NewBuildingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function getBreadcrumb(): string
    {
        return 'Редактировать ';
    }

    protected function beforeSave(): void
    {
        foreach ($this->data['customFieldsValues'] as $key => $value){
            if(!is_numeric($this->data['customFieldsValues'][$key]['value'])){
                $this->data['customFieldsValues'][$key]['value'] = '"' . $this->data['customFieldsValues'][$key]['value'] . '"';
            }
        }
    }
}
