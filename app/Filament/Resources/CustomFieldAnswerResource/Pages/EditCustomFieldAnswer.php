<?php

namespace App\Filament\Resources\CustomFieldAnswerResource\Pages;

use App\Filament\Resources\CustomFieldAnswerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCustomFieldAnswer extends EditRecord
{
    protected static string $resource = CustomFieldAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function getBreadcrumb(): string
    {
        return 'Редактировать ответ ' . $this->record->id;
    }
}
