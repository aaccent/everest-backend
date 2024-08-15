<?php

namespace App\Modules\Tool\Services\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Contracts\Filter\CategoryFieldRepositoryContact;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\CustomField\CustomFielFiltersdDto;
use App\Modules\Tool\Models\CategoryFields\CategoryField;

class CategoryFieldRepository implements CategoryFieldRepositoryContact
{
    public function getCustomFieldByObjectType(ObjectTypeEnum $objectTypeEnum)
    {
        return CategoryField::query()
            ->get()
            ->map(function (CategoryField $categoryField) use ($objectTypeEnum){
                return new CategoryFieldDto(
                    id: $categoryField->id,
                    name: $categoryField->name,
                    filters: $categoryField->fields->where('object_type', $objectTypeEnum)->map(function ($category) {
                        return new CustomFielFiltersdDto(
                            name: $category->name,
                            value: $category->value
                        );
                    })->toArray()
                );
            })->toArray();
    }


}
