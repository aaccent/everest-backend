<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\Object\GetObjectsByNewBuildingIdByOrderDto;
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
    public function getByIds(
        array $ids,
        int $page,
        int $perPage,
        ?LocationObjectDto $locationObjectDto = null,
        ?string $complexSeo = null,
        ?int  $typeOfLayoutId = null
    ): LengthAwarePaginator;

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

    public function getCharacteristics(int $objectId, int $typeId): array;

    public function getObjectsBySimilar(string $objectSeo, string $typeSimilar): array;

    public function getObjectsByNewBuildingIdByOrder(GetObjectsByNewBuildingIdByOrderDto $getObjectsByNewBuildingIdByOrderDto): LengthAwarePaginator;

    /**
     * @param string $newBuildingSeoUrl
     * @return array
     */
    public function getNewBuildingComplexDetailObjectsHouseNumbers(string $newBuildingSeoUrl): array;

    public function getNewBuildingComplexDetailLayoutTypes(string $complexSeo, int $perPage, int $page, ?array $objectIds): LengthAwarePaginator;

    public function getById(int $objectId): ObjectDto;

    public function getRentOneDayObjects(): array;
}
