<?php

namespace App\Modules\Tool\Services\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Tool\Contracts\Filter\CategoryFieldRepositoryContact;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\CustomField\CustomFieldFiltersDto;
use App\Modules\Tool\Helpers\FilterHelper;
use App\Modules\Tool\Models\CategoryFields\CategoryField;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomFieldTypeObject\CustomFieldTypeObject;
use App\Modules\Tool\Models\CustomFieldValueTemp;

class CategoryFieldRepository implements CategoryFieldRepositoryContact
{
    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @return CategoryFieldDto[]
     */
    public function getCustomFieldByObjectType(ObjectTypeEnum $objectTypeEnum, ?string $categoryPath, ?array $instancesIds = null): array
    {
        return CategoryField::query()
            ->whereHas('customFieldsTypeObjects', function ($query) use ($objectTypeEnum) {
                $query->where('type_id', $objectTypeEnum->value);
            })
            ->with(['customFieldsTypeObjects' => function ($query) use ($objectTypeEnum) {
                $query->where('type_id', $objectTypeEnum->value);
            }])
            ->get()
            ->map(function (CategoryField $categoryField) use ($categoryPath, $objectTypeEnum, $instancesIds) {
                return new CategoryFieldDto(
                    id: $categoryField->id,
                    name: $categoryField->name,
                    filters: $categoryField->customFieldsTypeObjects->map(function (CustomFieldTypeObject $customFieldTypeObject) use ($categoryPath, $instancesIds, $objectTypeEnum) {
                        $values = $customFieldTypeObject->customField->value;
                        $fieldType = $customFieldTypeObject->customField->field_type;

                        $categoryId = Category::query()
                            ->where('type_id', $objectTypeEnum->value)
                            ->where('seo_url', $categoryPath)->value('id');


                        $value = CustomFieldValueTemp::query()
                            ->where('object_type', $objectTypeEnum->value)
                            ->where('category_id', $categoryId)
                            ->where('custom_field_id', $customFieldTypeObject->customField->id)
                            ->first();


                        $decodedValue = $value ? json_decode($value->value, true) : null;

                        $valueValue = $decodedValue['value'][0] ?? null;

                        return new CustomFieldFiltersDto(
                            id: $customFieldTypeObject->customField->id,
                            name: $customFieldTypeObject->customField->name,
                            value: $valueValue,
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
