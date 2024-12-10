<?php

namespace App\Filament\Resources\NewBuildingResource\Pages;

use App\Filament\Resources\NewBuildingResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNewBuilding extends CreateRecord
{
    protected static string $resource = NewBuildingResource::class;

    public function getBreadcrumb(): string
    {
        return 'Создать ЖК';
    }

    protected function beforeCreate(): void
    {
        foreach ($this->data['customFieldsValues'] as $key => $value){
            if(!is_numeric($this->data['customFieldsValues'][$key]['value'])){
                if(!is_numeric($this->data['customFieldsValues'][$key]['value'])){
                    $this->data['customFieldsValues'][$key]['value'] = '"' . $this->data['customFieldsValues'][$key]['value'] . '"';
                }
            }
        }
    }
}
