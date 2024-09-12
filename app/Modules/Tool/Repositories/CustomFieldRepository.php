<?php

namespace App\Modules\Tool\Repositories;

use App\Modules\Tool\Contracts\CustomField\CustomFieldRepositoryContract;
use App\Modules\Tool\Dto\CustomField\CustomFieldDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Models\CustomField\CustomField;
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
        return CustomFieldValue::query()
            ->where('instance_id', $objectId)
            ->whereHas('customField', function (Builder $query) {
                $query->where('instance_type', CustomFieldInstanceEnum::OBJECT)
                    ->where('is_main', true);
            })
            ->get()
            ->map(function (CustomFieldValue $customFieldValue) {
                $item = $customFieldValue->value;

                if (is_array($item['value'])) {
                    $clone = implode(', ', $item['value']);
                } else {
                    $clone = $item['value'];
                }

                if ($customFieldValue->customField->slug === 'price') {
                    return null;
                }

                $value = $clone . " " . $customFieldValue->customField->prefix;

                if ($customFieldValue->customField->slug === 'floor') {
                    $value = $clone . " " . "этаж";
                }

                if ($customFieldValue->customField->slug === 'room') {

                    if ($item['value'][0] == 'Студия') {
                        $value = $clone;
                    } else {
                        $value = $clone . " " . "комн";
                    }
                }

                return [
                    'id' => $customFieldValue->id,
                    'value' => $value
                ];
            })
            ->filter()
            ->toArray();
    }

}
