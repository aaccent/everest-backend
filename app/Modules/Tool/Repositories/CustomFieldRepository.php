<?php

namespace App\Modules\Tool\Repositories;

use App\Modules\Tool\Contracts\CustomField\CustomFieldRepositoryContract;
use App\Modules\Tool\Dto\CustomField\CustomFieldDto;
use App\Modules\Tool\Models\CustomField\CustomField;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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
}
