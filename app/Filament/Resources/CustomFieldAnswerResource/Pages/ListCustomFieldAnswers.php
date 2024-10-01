<?php

namespace App\Filament\Resources\CustomFieldAnswerResource\Pages;

use App\Filament\Resources\CustomFieldAnswerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCustomFieldAnswers extends ListRecords
{
    protected static string $resource = CustomFieldAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getBreadcrumb(): string
    {
        return '';
    }
}
