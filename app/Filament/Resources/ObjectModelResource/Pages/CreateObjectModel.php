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
            $currentValue = $this->data['customFieldsValues'][$key]['value'];
            if(!is_numeric($currentValue)){
                if (substr($currentValue, 0, 1) !== '"' && substr($currentValue, -1) !== '"') {
                    $this->data['customFieldsValues'][$key]['value'] = '"' . $currentValue . '"';
                }
                elseif (substr($currentValue, 0, 1) === '"' && substr($currentValue, -1) !== '"') {
                    $this->data['customFieldsValues'][$key]['value'] = $currentValue . '"';
                }
                elseif (substr($currentValue, 0, 1) !== '"' && substr($currentValue, -1) === '"') {
                    $this->data['customFieldsValues'][$key]['value'] = '"' . $currentValue;
                }
            }
        }
    }

}
