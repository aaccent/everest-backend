<?php

namespace App\Modules\Tool\Repositories;

use App\Modules\Tool\Contracts\CustomField\CustomFieldRepositoryContract;
use App\Modules\Tool\Dto\CustomField\CustomFieldDto;
use App\Modules\Tool\Dto\CustomField\CustomFieldFiltersDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomField\CustomFieldAnswer;
use App\Modules\Tool\Models\CustomFieldValue\CustomFieldValue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use function Symfony\Component\String\s;

class CustomFieldRepository implements CustomFieldRepositoryContract
{
    public function getById(int $customFieldId): CustomFieldDto
    {
        $customField = CustomField::query()
            ->where('id', $customFieldId)
            ->first();

        if (is_null($customField)) {
            throw new ModelNotFoundException();
        }

        return $customField->toDto();
    }

    public function getShortCharacterisation(int $objectId): array
    {
//        TODO: перенести в другой репозиторий
        return CustomFieldValue::query()
            ->where('instance_id', $objectId)
            ->whereHas('customField', function (Builder $query) {
                $query->where('instance_type', CustomFieldInstanceEnum::OBJECT)
                    ->where('is_main', true);
            })
            ->get()
            ->map(function (CustomFieldValue $customFieldValue) {
                $item = $customFieldValue->value ?? null;

                if ($customFieldValue->customField->slug === 'price') {
                    return null;
                }

                $value = $item . " " . $customFieldValue->customField->prefix;

                if ($customFieldValue->customField->slug == 'floor_flat') {
                    $value = $item . " " . "этаж";
                }

                if (is_null($item)) {
                    $item = $customFieldValue->answer->answer;
                }

                if ($customFieldValue->customField->slug == 'room') {
                    if ($item == 'Студия') {
                        $value = $item;
                    } else {
                        $value = $item . " " . "комн";
                    }
                }

                if (is_null($item)) {
                    return null;
                }

                return [
                    'id' => $customFieldValue->id,
                    'value' => $value
                ];
            })
            ->filter()
            ->toArray();
    }

    public function getComplexDetailFilters(array $filtersIds): array
    {
        return CustomField::query()
            ->whereIn('id', $filtersIds)
            ->get()
            ->map(function (CustomField $customField) {
                $values = null;
                //TODO: рефакторинг
                if ($customField->field_type === CustomFieldTypeEnum::RANGE) {
                    $min = CustomFieldValue::query()
                        ->where('custom_field_id', $customField->id)
                        ->selectRaw('MIN((value->>0)::INTEGER) as min_value')
                        ->value('min_value');

                    $max = CustomFieldValue::query()
                        ->where('custom_field_id', $customField->id)
                        ->selectRaw('MAX((value->>0)::INTEGER) as max_value')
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
            })
            ->toArray();
    }


    /**
     * @return int[]
     */
    public function getComplexDetailFiltersIds(): array
    {
        return CustomField::query()
            ->whereIn('slug', ['room', 'price', 'square','floor_flat'])
            ->where('instance_type', CustomFieldInstanceEnum::OBJECT)
            ->get()
            ->pluck('id')
            ->toArray();
    }

}
