<?php

namespace App\Modules\Filter\Repositories;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Filter\Contracts\Filter\CategoryFieldRepositoryContact;
use App\Modules\Filter\Models\CategoryFields\CategoryField;
use App\Modules\Filter\Models\CustomField\CustomField;
use App\Modules\Filter\Models\CustomField\CustomFieldAnswer;
use App\Modules\Filter\Models\CustomFieldTypeObject\CustomFieldTypeObject;
use App\Modules\Filter\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\CustomField\CustomFieldFiltersDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;
use Illuminate\Database\Eloquent\Builder;

class CategoryFieldRepository implements CategoryFieldRepositoryContact
{
    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @return CategoryFieldDto[]
     */
    public function getCustomFieldByObjectType(?ObjectTypeEnum $objectTypeEnum, ?int $complexId, ?string $categoryPath = null, CustomFieldInstanceEnum $instanceType = CustomFieldInstanceEnum::OBJECT): array
    {
        $checkTypeQuery = function ($query) use ($objectTypeEnum) {
            $query->whereHas('categories', function ($categoriesQuery) use ($objectTypeEnum) {
                $categoriesQuery->where('type_id', $objectTypeEnum->value);
            });
        };

        return CategoryField::query()
            ->when(!is_null($objectTypeEnum), function ($query) use ($objectTypeEnum, $instanceType) {
                $query->with(['customFieldsTypeObjects' => function ($query) use ($instanceType, $objectTypeEnum) {
                    $query->where('type_id', $objectTypeEnum->value)
                        ->where('instance_type', $instanceType)
                        ->where('is_hidden', false);
                }])->whereHas('customFieldsTypeObjects', function (Builder $query) use ($objectTypeEnum) {
                        $query->where('type_id', $objectTypeEnum->value);
                    });
            })
            ->get()
            ->map(function (CategoryField $categoryField) use ($instanceType, $categoryPath, $objectTypeEnum, $complexId,$checkTypeQuery) {
                return new CategoryFieldDto(
                    id: $categoryField->id,
                    name: $categoryField->name,
                    filters: $categoryField->customFieldsTypeObjects->map(function (CustomFieldTypeObject $customFieldTypeObject) use ($instanceType, $categoryPath, $objectTypeEnum, $complexId, $checkTypeQuery) {
                        $categoryId = null;

                        if (!is_null($categoryPath)) {
                            $categoryId = Category::query()
                                ->where('type_id', $objectTypeEnum->value)
                                ->where('seo_url', $categoryPath)
                                ->value('id');
                        }

                        $values = null;

                        if ($customFieldTypeObject->customField->field_type === CustomFieldTypeEnum::RANGE) {
                            $objectIdsQuery = CustomFieldValue::query()
                                ->whereHas('customField', function (Builder $query) use ($instanceType) {
                                    $query->where('instance_type', $instanceType);
                                })
                                ->where('custom_field_id', $customFieldTypeObject->customField->id)
                                ->when(!is_null($complexId), function ($query) use ($complexId) {
                                    $query->withWhereHas('object', function ($query) use ($complexId) {
                                        $query->where('complex_id', $complexId);
                                    });
                                })
                                ->when(is_null($complexId), function ($query)use ($complexId, $checkTypeQuery){
                                    $query->whereHas('object', $checkTypeQuery);
                                })
                                ->pluck('instance_id');

                            if ($categoryId) {
                                $objectIds = ObjectModel::query()
                                    ->whereIn('id', $objectIdsQuery)
                                    ->whereHas('objectCategories', function (Builder $query) use ($categoryId) {
                                        $query->where('category_id', $categoryId);
                                    })
                                    ->pluck('id');
                            } else {
                                $objectIds = $objectIdsQuery;
                            }

                            $min = CustomFieldValue::query()
                                ->whereIn('instance_id', $objectIds)
                                ->whereHas('customField', function (Builder $query) use ($instanceType) {
                                    $query->where('instance_type', $instanceType);
                                })
                                ->when(!is_null($complexId), function ($query) use ($complexId) {
                                    $query->withWhereHas('object', function ($query) use ($complexId) {
                                        $query->where('complex_id', $complexId);
                                    });
                                })
                                ->where('custom_field_id', $customFieldTypeObject->customField->id)
                                ->selectRaw('MIN((value->>0)::FLOAT) as min_value')
                                ->when(is_null($complexId), function ($query)use ($complexId, $checkTypeQuery){
                                    $query->whereHas('object', $checkTypeQuery);
                                })
                                ->value('min_value');

                            $max = CustomFieldValue::query()
                                ->whereIn('instance_id', $objectIds)
                                ->whereHas('customField', function (Builder $query) use ($instanceType) {
                                    $query->where('instance_type', $instanceType);
                                })
                                ->when(!is_null($complexId), function ($query) use ($complexId) {
                                    $query->withWhereHas('object', function ($query) use ($complexId) {
                                        $query->where('complex_id', $complexId);
                                    });
                                })
                                ->where('custom_field_id', $customFieldTypeObject->customField->id)
                                ->selectRaw('MAX((value->>0)::FLOAT) as max_value')
                                ->when(is_null($complexId), function ($query)use ($complexId, $checkTypeQuery){
                                    $query->whereHas('object', $checkTypeQuery);
                                })
                                ->value('max_value');

                            $values = [
                                (float)$min, (float)$max
                            ];
                        }

                        if ($customFieldTypeObject->customField->field_type === CustomFieldTypeEnum::MULTILIST || $customFieldTypeObject->customField->field_type === CustomFieldTypeEnum::INLINE_MULTILIST) {
                            $objectIdsQuery = CustomFieldValue::query()
                                ->where('custom_field_id', $customFieldTypeObject->customField->id)
                                ->whereHas('customField', function (Builder $query) use ($instanceType) {
                                    $query->where('instance_type', $instanceType);
                                })
                                ->when(!is_null($complexId), function ($query) use ($complexId) {
                                    $query->withWhereHas('object', function ($query) use ($complexId) {
                                        $query->where('complex_id', $complexId);
                                    });
                                })
                                ->when(is_null($complexId), function ($query)use ($complexId, $checkTypeQuery){
                                    $query->whereHas('object', $checkTypeQuery);
                                })
                                ->pluck('instance_id');

                            if ($categoryId) {
                                $objectIds = ObjectModel::query()
                                    ->whereIn('id', $objectIdsQuery)
                                    ->when(!is_null($complexId), function ($query) use ($complexId) {
                                        $query->withWhereHas('object', function ($query) use ($complexId) {
                                            $query->where('complex_id', $complexId);
                                        });
                                    })
                                    ->whereHas('objectCategories', function (Builder $query) use ($categoryId) {
                                        $query->where('category_id', $categoryId);
                                    })
                                    ->pluck('id')
                                    ->toArray();
                            } else {
                                $objectIds = $objectIdsQuery->toArray();
                            }

                            $values = CustomFieldAnswer::query()
                                ->where('custom_field_id', $customFieldTypeObject->customField->id)
                                ->when(!is_null($complexId), function ($query) use ($complexId) {
                                    $query->withWhereHas('customField', function ($query) use ($complexId) {
                                        $query->withWhereHas('customFieldValues', function ($query) use ($complexId) {
                                            $query->withWhereHas('object', function ($query) use ($complexId) {
                                                $query->where('complex_id', $complexId);
                                            });
                                        });
                                    });
                                })
                                ->get()
                                ->pluck('answer')
                                ->toArray();
                        }

                        return new CustomFieldFiltersDto(
                            id: $customFieldTypeObject->customField->id,
                            name: $customFieldTypeObject->customField->name,
                            value: $values,
                            fieldType: $customFieldTypeObject->customField->field_type,
                            prefix: $customFieldTypeObject->customField->prefix,
                        );

                    })->toArray()
                );
            })->toArray();
    }


    public function getMainCustomFieldByObjectType(ObjectTypeEnum $objectTypeEnum, ?int $complexId = null): array
    {
        $checkTypeQuery = function ($query) use ($objectTypeEnum) {
            $query->whereHas('categories', function ($categoriesQuery) use ($objectTypeEnum) {
                $categoriesQuery->where('type_id', $objectTypeEnum->value);
            });
        };

        return CustomField::query()
            ->where('instance_type', CustomFieldInstanceEnum::OBJECT)
            ->where('is_hidden', false)
            ->withWhereHas('customFieldsTypeObjects', function ($query) use ($objectTypeEnum) {
                $query->where('type_id', $objectTypeEnum->value)
                    ->where('is_main', true);
            })
            ->get()
            ->map(function (CustomField $customField) use ($objectTypeEnum, $complexId,$checkTypeQuery) {
//                вынести
                $values = null;

                if ($customField->field_type === CustomFieldTypeEnum::RANGE) {
                    $min = CustomFieldValue::query()
                        ->where('custom_field_id', $customField->id)
                        ->selectRaw('MIN((value->>0)::FLOAT) as min_value')
                        ->when(!is_null($complexId), function ($query) use ($complexId) {
                            $query->whereHas('object', function ($query) use ($complexId) {
                                $query->where('complex_id', $complexId);
                            });
                        })
                        ->when(is_null($complexId), function ($query)use ($complexId, $checkTypeQuery){
                            $query->whereHas('object', $checkTypeQuery);
                        })
                        ->value('min_value');

                    $max = CustomFieldValue::query()
                        ->where('custom_field_id', $customField->id)
                        ->selectRaw('MAX((value->>0)::FLOAT) as max_value')
                        ->when(!is_null($complexId), function ($query) use ($complexId) {
                            $query->whereHas('object', function ($query) use ($complexId) {
                                $query->where('complex_id', $complexId);
                            });
                        })
                        ->when(is_null($complexId), function ($query)use ($complexId, $checkTypeQuery){
                            $query->whereHas('object', $checkTypeQuery);
                        })
                        ->value('max_value');

                    $values = [
                        (float)$min, (float)$max
                    ];
                }

                if ($customField->field_type === CustomFieldTypeEnum::MULTILIST || $customField->field_type === CustomFieldTypeEnum::INLINE_MULTILIST) {
                    $ids = CustomFieldValue::query()
                        ->where('custom_field_id', $customField->id)
                        ->when(!is_null($complexId), function ($query) use ($complexId) {
                            $query->whereHas('object', function ($query) use ($complexId) {
                                $query->where('complex_id', $complexId);
                            });
                        })
                        ->when(is_null($complexId), function ($query)use ($complexId, $checkTypeQuery){
                            $query->whereHas('object', $checkTypeQuery);
                        })
                        ->get()

                        ->pluck('custom_field_answer_id')
                        ->toArray();

                    $values = CustomFieldAnswer::query()
                        ->whereIn('id', $ids)
                        ->get()
                        ->pluck('answer')
                        ->toArray();
                }

                return new CustomFieldFiltersDto(
                    id: $customField->id,
                    name: $customField->name,
                    value: $values,
                    fieldType: $customField->field_type,
                    prefix: $customField->prefix,
                );
            })
            ->toArray();
    }

    public function getComplexFiltersMain(): array
    {
        return CustomField::query()
            ->where('instance_type', CustomFieldInstanceEnum::COMPLEX)
            ->where('is_hidden', false)
            ->where('is_main', true)
            ->get()
            ->map(function (CustomField $customField) {
                $values = null;
                //TODO: рефакторинг
                if ($customField->field_type === CustomFieldTypeEnum::RANGE) {
                    $min = CustomFieldValue::query()
                        ->where('custom_field_id', $customField->id)
                        ->whereRaw("value->>0 ~ '^[0-9.]+$'")
                        ->selectRaw('MIN((value->>0)::FLOAT) as min_value')
                        ->value('min_value');

                    $max = CustomFieldValue::query()
                        ->where('custom_field_id', $customField->id)
                        ->whereRaw("value->>0 ~ '^[0-9.]+$'")
                        ->selectRaw('MAX((value->>0)::FLOAT) as max_value')
                        ->value('max_value');

                    $values = [
                        $min, $max
                    ];
                }

                if ($customField->field_type === CustomFieldTypeEnum::MULTILIST || $customField->field_type === CustomFieldTypeEnum::INLINE_MULTILIST) {
                    $ids = CustomFieldValue::query()
                        ->where('custom_field_id', $customField->id)
                        ->get()
                        ->pluck('custom_field_answer_id')
                        ->toArray();

                    $values = CustomFieldAnswer::query()
                        ->whereIn('id', $ids)
                        ->get()
                        ->pluck('answer')
                        ->toArray();
                }

                return new CustomFieldFiltersDto(
                    id: $customField->id,
                    name: $customField->name,
                    value: $values,
                    fieldType: $customField->field_type,
                    prefix: $customField->prefix,
                );
            })->toArray();
    }

    public function getCustomFieldByComplex(): array
    {
        return CategoryField::query()
            ->withWhereHas('fields', function ($query) {
                $query->where('is_hidden', false)
                    ->where('instance_type', CustomFieldInstanceEnum::COMPLEX);
            })
            ->get()
            ->map(function (CategoryField $categoryField) {
                return new CategoryFieldDto(
                    id: $categoryField->id,
                    name: $categoryField->name,
                    filters: $categoryField->customFieldsTypeObjects->map(function (CustomFieldTypeObject $customFieldTypeObject) {
                        $values = null;

                        if ($customFieldTypeObject->customField->field_type === CustomFieldTypeEnum::RANGE) {
                            $objectIdsQuery = CustomFieldValue::query()
                                ->whereHas('customField', function (Builder $query) {
                                    $query->where('instance_type', CustomFieldInstanceEnum::COMPLEX);
                                })
                                ->where('custom_field_id', $customFieldTypeObject->customField->id)
                                ->pluck('instance_id');


                            $objectIds = $objectIdsQuery;

                            $min = CustomFieldValue::query()
                                ->whereIn('instance_id', $objectIds)
                                ->whereHas('customField', function (Builder $query) {
                                    $query->where('instance_type', CustomFieldInstanceEnum::COMPLEX);
                                })
                                ->where('custom_field_id', $customFieldTypeObject->customField->id)
                                ->selectRaw('MIN((value->>0)::FLOAT) as min_value')
                                ->value('min_value');

                            $max = CustomFieldValue::query()
                                ->whereIn('instance_id', $objectIds)
                                ->whereHas('customField', function (Builder $query) {
                                    $query->where('instance_type', CustomFieldInstanceEnum::COMPLEX);
                                })
                                ->where('custom_field_id', $customFieldTypeObject->customField->id)
                                ->selectRaw('MAX((value->>0)::FLOAT) as max_value')
                                ->value('max_value');

                            $values = [
                                (float)$min, (float)$max
                            ];
                        }

                        if ($customFieldTypeObject->customField->field_type === CustomFieldTypeEnum::MULTILIST || $customFieldTypeObject->customField->field_type === CustomFieldTypeEnum::INLINE_MULTILIST) {
                            $objectIdsQuery = CustomFieldValue::query()
                                ->where('custom_field_id', $customFieldTypeObject->customField->id)
                                ->whereHas('customField', function (Builder $query) {
                                    $query->where('instance_type', CustomFieldInstanceEnum::COMPLEX);
                                })
                                ->pluck('instance_id');

                            $objectIds = $objectIdsQuery->toArray();

                            $values = CustomFieldAnswer::query()
                                ->where('custom_field_id', $customFieldTypeObject->customField->id)
                                ->get()
                                ->pluck('answer')
                                ->toArray();
                        }

                        return new CustomFieldFiltersDto(
                            id: $customFieldTypeObject->customField->id,
                            name: $customFieldTypeObject->customField->name,
                            value: $values,
                            fieldType: $customFieldTypeObject->customField->field_type,
                            prefix: $customFieldTypeObject->customField->prefix,
                        );

                    })->toArray()
                );
            })->toArray();
    }
}
