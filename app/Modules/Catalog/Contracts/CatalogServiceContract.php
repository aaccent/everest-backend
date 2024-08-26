<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\Category2Dto;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingsDto;
use App\Modules\Catalog\Dto\NewBuilding\GroupedObjectDTO;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDetailDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Dto\Object\ObjectDetailDto;
use App\Modules\Catalog\Dto\ObjectDetailPageDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Dto\Type\TypeDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Http\Requests\GetSimilarRequest;
use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Kalnoy\Nestedset\Collection;

interface CatalogServiceContract
{
    /**
     * @return array<TypeDto>
     */
    public function getAllCategories(): array;

    /**
     * @param GetSecondaryHousingDto $getSecondaryHousingDto
     * @param int $page
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getObjectCatalog(GetSecondaryHousingDto $getSecondaryHousingDto, int $page, int $perPage): LengthAwarePaginator;

    /**
     * @param GetNewBuildingsDto $getSubCategoriesDto
     * @param int $page
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getNewBuildings(GetNewBuildingsDto $getSubCategoriesDto, int $page, int $perPage): LengthAwarePaginator;

    /**
     * @param array $pathParts
     * @return array
     */
    public function getCategoriesByPathNewBuildings(array $pathParts): array;

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPath(array $pathParts): array;

    public function getCategoryCatalogRentOneDay(): array;

    public function getCategoriesByObjectDealType(ObjectDealTypeEnum $dealTypeEnum): array;

    /**
     * @param array $pathParts
     * @return NewBuildingDto
     */
    public function getNewBuildingComplex(string $code): NewBuildingDetailDto;

    /**
     * @param $newBuildingId
     * @return GroupedObjectDTO
     */
    public function getObjectsByNewBuildingId($newBuildingId): array;

    public function getObjectDetailPage(ObjectTypeEnum $objectType, string $objectCode, array $pathParts): ObjectDetailPageDto;

    public function getSimilarObjects(string $objectId, string $type): array;
}
