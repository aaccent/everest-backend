<?php

namespace App\Modules\Filter\Contracts\CustomField;

use App\Modules\Tool\Dto\CustomField\CustomFieldDto;

interface CustomFieldRepositoryContract
{
    public function getById(int $customFieldId): CustomFieldDto;

    public function getShortCharacterisation(int $objectId): array;

    public function getComplexDetailFilters(array $filtersIds): array;

    /**
     * @return int[]
     */
    public function getComplexDetailFiltersIds(): array;

    public function getFilterBySlug(array $slugs): array;
}

