<?php

namespace App\Filament\Resources\ObjectModelResource\Pages;


use App\Filament\Resources\ObjectModelResource;
use Filament\Resources\Pages\CreateRecord;


class CreateObjectModel extends CreateRecord
{
    protected static string $resource = ObjectModelResource::class;

    public function getBreadcrumb(): string
    {
        return 'Создать объект';
    }

    public function getTitle(): string
    {
        return 'Создать объект';
    }

    protected function afterCreate()
    {
        $this->record->update([
            'h1' => $this->record->title,
            'publication_time' => now()
        ]);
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
