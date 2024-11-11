<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\ExampleContract;
use App\Modules\Filter\Contracts\CustomField\CustomFieldRepositoryContract;

class ExampleService implements ExampleContract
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
