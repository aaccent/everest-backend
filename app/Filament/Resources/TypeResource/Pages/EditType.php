<?php

namespace App\Filament\Resources\TypeResource\Pages;

use App\Filament\Resources\TypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditType extends EditRecord
{
    protected static string $resource = TypeResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getBreadcrumb(): string
    {
        return 'Редактировать тип';
    }

    public function getTitle(): string
    {
        return 'Редактировать иконку типа объекта';
    }
}
