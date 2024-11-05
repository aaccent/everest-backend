<?php

namespace App\Modules\Tool\Repositories;

use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Filter\Models\CustomField\CustomField;
use App\Modules\Filter\Models\CustomField\CustomFieldAnswer;
use App\Modules\Tool\Contracts\Filter\FilterRepositoryContract;
use App\Modules\Tool\Dto\CustomField\CustomFieldDto;
use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use Illuminate\Database\Eloquent\Builder;

class FilterRepository implements FilterRepositoryContract
{
    public function __construct()
    {
    }

    /**
     * @param FilterCustomFieldDto[] $data
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getObjectsByFilter(?array $data, ObjectTypeEnum $objectTypeEnum, SortFilterEnum $sortType, CustomFieldInstanceEnum $customFieldInstanceEnum, bool $rent = false)
    {
        $compileQuery = $this->compileQuery($data, $objectTypeEnum, $sortType, $customFieldInstanceEnum, $rent);

        return $compileQuery->get();
    }

    /**
     * @param FilterCustomFieldDto[] $data
     * @return Builder
     */
    private function compileQuery(?array $data, ObjectTypeEnum $objectTypeEnum, SortFilterEnum $sortType, CustomFieldInstanceEnum $customFieldInstanceEnum, $rent): Builder
    {
        $baseQuery = $this->getBaseQuery($customFieldInstanceEnum,$objectTypeEnum, $sortType, $rent);
        if (!is_null($data)) {
            foreach ($data as $customField) {

                $customFieldDto = CustomField::find($customField->customFieldId)->toDto();

                $baseQuery
                    ->whereHas('customFieldsValues', function (Builder $subQuery) use ($customFieldDto, $customField) {
                        $subQuery = $subQuery->where('custom_field_id', $customFieldDto->id);
                        $this->applyCustomField(query: $subQuery, customFieldDto: $customFieldDto, value: $customField->value);
                    });
            }
        }

        return $baseQuery;
    }

    private function getBaseQuery(CustomFieldInstanceEnum $customFieldInstanceEnum, ObjectTypeEnum $objectTypeEnum, SortFilterEnum $sortType, bool $rent): Builder
    {
        $baseQuery = $customFieldInstanceEnum->getModel($objectTypeEnum)
            ->when($customFieldInstanceEnum === CustomFieldInstanceEnum::OBJECT && $rent, function (Builder $subQuery) use ($customFieldInstanceEnum) {
                $subQuery->where('deal_type', ObjectDealTypeEnum::RENT);
            })
            ->with(['customFieldsValues']);

        return $this->applySort($baseQuery, $sortType);
    }

    private function applyCustomField(Builder $query, CustomFieldDto $customFieldDto, mixed $value)
    {
        match ($customFieldDto->fieldType) {
            CustomFieldTypeEnum::TEXT => $this->filterText($query, $value),
            CustomFieldTypeEnum::MULTILIST, CustomFieldTypeEnum::INLINE_MULTILIST => $this->filterMultiList($query, $value, $customFieldDto->id),
            CustomFieldTypeEnum::TOGGLE => $this->filterToogle($query, $value),
            CustomFieldTypeEnum::RANGE => $this->filterRange($query, $value),
            CustomFieldTypeEnum::LIST => $this->filterList($query, $value),
        };
    }

//    Придумать что можно будет сделать
    public function applySort(Builder $query, SortFilterEnum $sortType): Builder
    {
        return match ($sortType) {
            SortFilterEnum::DEFAULT => $query->orderBy('id'),
            SortFilterEnum::CHEAP_FIRST => $query->orderBy('price', 'asc'),
            SortFilterEnum::EXPENSIVE_FIRST => $query->orderBy('price', 'desc'),
            SortFilterEnum::PRICE_PER_M2_CHEAP_FIRST => $query->orderBy('price', 'asc'),
            SortFilterEnum::PRICE_PER_M2_EXPENSIVE_FIRST => $query->orderBy('price', 'desc'),
            SortFilterEnum::DATE => $query->orderBy('created_at', 'desc'),
            SortFilterEnum::POPULARITY => $query->orderBy('price', 'desc'),
        };
    }

    private function filterText(Builder $query, mixed $value): void
    {
        $query->where('value', 'ilike', '%' . $value . '%');
    }

    private function filterMultiList(Builder $query, array $value, int $customFieldId): void
    {
        $query->where(function ($subQuery) use ($value, $customFieldId) {
            foreach ($value as $item) {
                $id = CustomFieldAnswer::query()
                    ->where('custom_field_id', $customFieldId)
                    ->where('answer', $item)
                    ->first();

                if (is_null($id)) {
                    continue;
                }

                $subQuery->orWhere('custom_field_answer_id', $id->id);
            }
        });
    }

    private function filterList(Builder $query, mixed $value)
    {
        $query->where('value->value', $value);
    }

    private function filterToogle(Builder $query, mixed $value)
    {
        if (is_bool($value)) {
            $query->where('value->value', $value);
        }

    }

    private function filterRange(Builder $query, array $value)
    {
        // костыль
        $query->whereRaw("CAST(value->>0 AS NUMERIC) BETWEEN ? AND ?", [$value[0], $value[1]]);
    }


}
