<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\CustomFieldContract;
use App\Modules\Tool\Contracts\CustomField\CustomFieldRepositoryContract;

class CustomFieldService implements CustomFieldContract
{
    public function __construct(
        private CustomFieldRepositoryContract $customFieldRepository,
    )
    {
    }

    public function getShortCharacterisation(int $objectId): array
    {
        return $this->customFieldRepository->getShortCharacterisation($objectId);
    }
}
