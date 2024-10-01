<?php

namespace App\Filament\Resources\CustomFieldAnswerResource\Pages;

use App\Filament\Resources\CustomFieldAnswerResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomFieldAnswer extends CreateRecord
{
    protected static string $resource = CustomFieldAnswerResource::class;

    public function getBreadcrumb(): string
    {
        return 'Создать ответ';
    }
}
