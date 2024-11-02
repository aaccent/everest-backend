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
        $this->record->h1 = $this->record->title;
    }
}
