<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\Object\ObjectDetailDto;
use App\Modules\Catalog\Dto\Object\ObjectGalleryDto;
use App\Modules\Catalog\Dto\ObjectDto;

interface ObjectRepositoryContract
{
    /**
     * @param array<int> $ids
     * @return array<ObjectDto>
     */
    public function getByIds(array $ids): array;

    /**
     * @return array<ObjectDto>
     */
    public function getNewObjects(): array;

    /**
     * @param string $seoUrl
     * @return ObjectDetailDto
     */
    public function getObjectBySeoUrl(string $seoUrl): ObjectDetailDto;

    /**
     * @param int $objectId
     * @return ObjectGalleryDto[]
     */
    public function getObjectGalleryByObjectId(int $objectId): array;

    public function getCharacteristics(): array;
}
