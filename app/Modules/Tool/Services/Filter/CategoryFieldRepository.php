<?php

namespace App\Modules\Tool\Services\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Tool\Contracts\Filter\CategoryFieldRepositoryContact;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\CustomField\CustomFieldFiltersDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Helpers\FilterHelper;
use App\Modules\Tool\Models\CategoryFields\CategoryField;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomFieldTypeObject\CustomFieldTypeObject;
use App\Modules\Tool\Models\CustomFieldValueTemp;
use Illuminate\Database\Eloquent\Builder;

class CategoryFieldRepository implements CategoryFieldRepositoryContact
{
    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @return CategoryFieldDto[]
     */
    public function getCustomFieldByObjectType(ObjectTypeEnum $objectTypeEnum, bool $rent = false, ?string $categoryPath = null): array
    {
        return CategoryField::query()
            ->whereHas('customFieldsTypeObjects', function ($query) use ($objectTypeEnum) {
                $query->where('type_id', $objectTypeEnum->value);
            })
            ->when($rent, function (Builder $query) use ($rent) {
                $query->whereHas('fields', function ($query) use ($rent) {
                    $query->where('object_type', ObjectTypeEnum::RENT);
                });
            })
            ->with(['customFieldsTypeObjects' => function ($query) use ($objectTypeEnum) {
                $query->where('type_id', $objectTypeEnum->value);
            }])
            ->get()
            ->map(function (CategoryField $categoryField) use ($categoryPath, $objectTypeEnum) {
                return new CategoryFieldDto(
                    id: $categoryField->id,
                    name: $categoryField->name,
                    filters: $categoryField->customFieldsTypeObjects->map(function (CustomFieldTypeObject $customFieldTypeObject) use ($categoryPath, $objectTypeEnum) {

                        if (!is_null($categoryPath)) {
                            $categoryId = Category::query()
                                ->where('type_id', $objectTypeEnum->value)
                                ->where('seo_url', $categoryPath)->value('id');
                        }

                        $customFieldTemp = CustomFieldValueTemp::query()
                            ->where('object_type', $objectTypeEnum->value)
                            ->when($categoryPath, function (Builder $query) use ($categoryId, $objectTypeEnum) {
                                $query->where('category_id', $categoryId);
                            })
                            ->where('custom_field_id', $customFieldTypeObject->customField->id)
                            ->first();

                        $value = $customFieldTemp->value ?? null;

                        return new CustomFieldFiltersDto(
                            id: $customFieldTypeObject->customField->id,
                            name: $customFieldTypeObject->customField->name,
                            value: $value['value'] ?? null,
                            fieldType: $customFieldTypeObject->customField->field_type,
                            prefix: $customFieldTypeObject->customField->prefix,
                        );

                    })->toArray()
                );
            })->toArray();
    }

    public function getMainCustomFieldByObjectType(ObjectTypeEnum $objectTypeEnum, ?string $categoryPath = null): array
    {
        return CustomField::query()
            ->where('is_main', true)
            ->with(['customFieldsTypeObjects' => function ($query) use ($objectTypeEnum) {
                $query->where('type_id', $objectTypeEnum->value);
            }])
            ->get()
            ->map(function (CustomField $customField) use ($objectTypeEnum, $categoryPath) {
                $value = $customFieldTemp->value ?? null;

                $categoryId = Category::query()
                    ->where('type_id', $objectTypeEnum->value)
                    ->where('seo_url', $categoryPath)->value('id');

                $customFieldTemp = CustomFieldValueTemp::query()
                    ->where('object_type', $objectTypeEnum->value)
                    ->where('category_id', $categoryId)
                    ->where('custom_field_id', $customField->id)
                    ->first();

                $value = $customFieldTemp->value ?? null;

                return new CustomFieldFiltersDto(
                    id: $customField->id,
                    name: $customField->name,
                    value: $value['value'] ?? null,
                    fieldType: $customField->field_type,
                    prefix: $customField->prefix,
                );
            })
            ->toArray();
    }

    public function getComplexFilters(): array
    {
        return CustomField::query()
            ->where('instance_type', CustomFieldInstanceEnum::COMPLEX)
            ->get()
            ->map(function (CustomField $customField) {
                $customFieldTemp = CustomFieldValueTemp::query()
                    ->where('instance_type', CustomFieldInstanceEnum::COMPLEX)
                    ->where('custom_field_id', $customField->id)
                    ->first();

                $value = $customFieldTemp->value ?? null;

                return new CustomFieldFiltersDto(
                    id: $customField->id,
                    name: $customField->name,
                    value: $value['value'] ?? null,
                    fieldType: $customField->field_type,
                    prefix: $customField->prefix,
                );
            })->toArray();

    }

}
