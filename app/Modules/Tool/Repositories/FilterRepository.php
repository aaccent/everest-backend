<?php

namespace App\Modules\Tool\Repositories;

use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Tool\Contracts\Filter\FilterRepositoryContract;
use App\Modules\Tool\Dto\CustomField\CustomFieldDto;
use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Enum\CustomFieldTypeEnum;
use App\Modules\Tool\Models\CustomField\CustomField;
use Illuminate\Database\Eloquent\Builder;

class FilterRepository implements FilterRepositoryContract
{
    public function __construct(

    )
    {
    }

    /**
     * @param FilterCustomFieldDto[] $data
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getObjectsByFilter(array $data)
    {
        $compileQuery = $this->compileQuery($data);

        return $compileQuery->get();
    }

    /**
     * @param FilterCustomFieldDto[] $data
     * @return Builder
     */
    private function compileQuery(array $data): Builder
    {
        $baseQuery = $this->getBaseQuery($data);

        foreach ($data as $customField) {
            $customFieldDto = CustomField::find($customField->customFieldId)->toDto();

            $baseQuery->whereHas('customFieldsValues', function (Builder $subQuery) use($customFieldDto, $customField) {
               $this->applyCustomField(query: $subQuery, customFieldDto: $customFieldDto, value: $customField->value);
            });
        }

        return $baseQuery;
    }

    private function getBaseQuery(?array $filters): Builder
    {
        $baseQuery = ObjectModel::with(['customFieldsValues']);

        return $baseQuery->orderBy('id');
    }

    private function applyCustomField(Builder $query, CustomFieldDto $customFieldDto, mixed $value)
    {
        match ($customFieldDto->fieldType) {
            CustomFieldTypeEnum::TEXT => $this->filterText($query, $value),
            CustomFieldTypeEnum::MULTILIST => $this->filterMultiList($query, $value),
            CustomFieldTypeEnum::TOGGLE => $this->filterToogle($query, $value),
            CustomFieldTypeEnum::RANGE => $this->filterRange($query, $customFieldDto->value,$value),
            CustomFieldTypeEnum::LIST => $this->filterMultiList($query, $value),

        };
    }

    private function filterText(Builder $query, mixed $value): void
    {
        $query->where('value->value', 'ilike', '%' . $value . '%');
    }

    private function filterMultiList(Builder $query, mixed $value)
    {
        $values = is_array($value)
            ? $value
            : [$value];

        foreach ($values as $value) {
            $query->whereJsonContains('value->value', $value);
        }
    }

    private function filterToogle(Builder $query, mixed $value)
    {
        $value = $value === 'true';
        $query->where('value->value', $value);
    }

    private function filterRange(Builder $query,array $answers, int $value)
    {
        $answer = $answers['value'];

        $query->whereBetween('value->value', [$answer['min'], $answer['max']]);
    }





}
