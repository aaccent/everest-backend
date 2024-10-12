<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeDto;
use App\Modules\Catalog\Dto\Object\ObjectDetailDto;
use App\Modules\Catalog\Dto\Object\ObjectGalleryDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Location\Dto\LocationObjectDto;
use Illuminate\Pagination\LengthAwarePaginator;

interface ObjectRepositoryContract
{
    /**
     * @param array<int> $ids
     * @param int $page
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getByIds(array $ids, int $page, int $perPage, ?LocationObjectDto $locationObjectDto = null): LengthAwarePaginator;

    /**
     * @return array<ObjectDto>
     */
    public function getNewObjects(): array;

    /**
     * @param string $seoUrl
     * @return ObjectDetailDto
     */
    public function getObjectBySeoUrl(string $seoUrl): ObjectDetailDto;

    public function getByCode(string $code): ObjectDto;

    /**
     * @param int $objectId
     * @return ObjectGalleryDto[]
     */
    public function getObjectGalleryByObjectId(int $objectId): array;

    public function getCharacteristics(int $objectId): array;
    public function getObjectsBySimilar(string $objectSeo,  string $typeSimilar): array;
    public function getObjectsByNewBuildingIdByOrder(string $newBuildingSeo,int $houseNumber, array $objectIds, ?array $filters = null, bool $withType = false): array;
    /**
     * @param string $newBuildingSeoUrl
     * @return array
     */
    public function getNewBuildingComplexDetailObjectsHouseNumbers(string $newBuildingSeoUrl): array;

    /**
     * @param string $complexSeo
     * @return GroupBylLayoutTypeDto[]
     */
    public function getNewBuildingComplexDetailLayoutTypes(string $complexSeo);
}
