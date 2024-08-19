<?php

namespace App\Modules\Tool\Observers;

use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;
use App\Modules\Tool\Models\CustomField\CustomField;

class CustomFieldObserver
{
    public function creating(CustomField $customField): void
    {
        $answer = $this->getAnswersWithFormat($customField->field_type, $customField->answers);

        $customField->answers = $answer;
    }

    private function getAnswersWithFormat(CustomFieldTypeEnum $customFieldTypeEnum, mixed $answers): array|null
    {
        return match ($customFieldTypeEnum) {
            CustomFieldTypeEnum::MULTILIST,
            CustomFieldTypeEnum::LIST,
            CustomFieldTypeEnum::RANGE => ['value' => $answers],

            CustomFieldTypeEnum::TEXT,
            CustomFieldTypeEnum::TOGGLE => null,
        };
    }
}
