<?php

namespace App\Filament\Resources\ObjectModelResource\Pages;


use App\Filament\Resources\ObjectModelResource;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomFieldValue\CustomFieldValue;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditObjectModel extends EditRecord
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
        return 'Редактировать ' . $this->record->name;
    }

    public function getTitle(): string
    {
        return 'Редактировать объект';
    }

    protected function beforeSave(): void
    {
        foreach ($this->data['customFieldsValues'] as $key => $value){
            $currentValue = $this->data['customFieldsValues'][$key]['value'];
            if(!is_numeric($currentValue)){
                if (substr($currentValue, 0, 1) !== '"' && substr($currentValue, -1) !== '"') {
                    $this->data['customFieldsValues'][$key]['value'] = '"' . $currentValue . '"';
                }
                elseif (substr($currentValue, 0, 1) === '"' && substr($currentValue, -1) !== '"') {
                    // Add quote only to the right
                    $this->data['customFieldsValues'][$key]['value'] = $currentValue . '"';
                }
                elseif (substr($currentValue, 0, 1) !== '"' && substr($currentValue, -1) === '"') {
                    $this->data['customFieldsValues'][$key]['value'] = '"' . $currentValue;
                }
            }
        }

        $this->record->h1 = $this->record->title;
    }
}
