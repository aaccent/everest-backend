<?php

namespace App\Modules\Tool\Services\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Contracts\Filter\CategoryFieldRepositoryContact;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\CustomField\CustomFieldFiltersDto;
use App\Modules\Tool\Models\CategoryFields\CategoryField;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomFieldTypeObject\CustomFieldTypeObject;

class CategoryFieldRepository implements CategoryFieldRepositoryContact
{
    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @return CategoryFieldDto[]
     */
    public function getCustomFieldByObjectType(ObjectTypeEnum $objectTypeEnum): array
    {
        return CategoryField::query()
            ->whereHas('customFieldsTypeObjects', function ($query) use ($objectTypeEnum) {
                $query->where('type_id', $objectTypeEnum->value);
            })
            ->with(['customFieldsTypeObjects' => function ($query) use ($objectTypeEnum) {
                $query->where('type_id', $objectTypeEnum->value);
            }])
            ->get()
            ->map(function (CategoryField $categoryField) {
                return new CategoryFieldDto(
                    id: $categoryField->id,
                    name: $categoryField->name,
                    filters: $categoryField->customFieldsTypeObjects->map(function (CustomFieldTypeObject $customFieldTypeObject) {
                        return new CustomFieldFiltersDto(
                            id: $customFieldTypeObject->customField->id,
                            name: $customFieldTypeObject->customField->name,
                            value: $customFieldTypeObject->customField->value,
                            fieldType: $customFieldTypeObject->customField->field_type,
                            prefix: $customFieldTypeObject->customField->prefix,
                        );
                    })->toArray()
                );
            })->toArray();
    }
    public function getMainCustomFieldByObjectType(ObjectTypeEnum $objectTypeEnum): array
    {
        return CustomField::query()
            ->where('is_main', true)
            ->with(['customFieldsTypeObjects' => function ($query) use ($objectTypeEnum) {
                $query->where('type_id', $objectTypeEnum->value);
            }])
            ->get()
            ->map(function (CustomField $customField) {
                return new CustomFieldFiltersDto(
                    id: $customField->id,
                    name: $customField->name,
                    value: $customField->value,
                    fieldType: $customField->field_type,
                    prefix: $customField->prefix,
                );
            })
            ->toArray();
    }

}
