<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\Object\GetObjectsByNewBuildingIdByOrderDto;
use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeDto;
use App\Modules\Catalog\Dto\Object\ObjectDetailDto;
use App\Modules\Catalog\Dto\Object\ObjectGalleryDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Location\Dto\LocationObjectDto;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use Illuminate\Pagination\LengthAwarePaginator;

interface ObjectRepositoryContract
{
    /**
     * @param array $ids
     * @param int $page
     * @param int $perPage
     * @param LocationObjectDto|null $locationObjectDto
     * @param int|null $complexId
     * @param int|null $typeOfLayoutId
     * @param ObjectTypeEnum|null $objectType
     * @param bool|null $isNewObjects
     * @param string|null $dealType
     * @return LengthAwarePaginator
     */
    public function getByIds(
        array              $ids,
        int                $page,
        int                $perPage,
        ?LocationObjectDto $locationObjectDto = null,
        ?int               $complexId = null,
        ?int               $typeOfLayoutId = null,
        ?ObjectTypeEnum    $objectType = null,
        ?bool              $isNewObjects = null,
        ?string            $dealType = null,
        SortFilterEnum     $sortFilter = SortFilterEnum::DEFAULT,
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
     * @param string $complexId
     * @return array
     */
    public function getComplexDetailObjectsHouseNumbers(int $complexId): array;

    public function getComplexDetailLayoutTypes(int $complexId, int $perPage, int $page, ?array $objectIds): LengthAwarePaginator;

    public function getById(int $objectId): ObjectDto;

    public function getRentOneDayObjects(
        int    $perPage,
        int    $page,
        ?array $objectIds
    ): LengthAwarePaginator;
}
