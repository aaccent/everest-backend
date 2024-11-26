<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\Category2Dto;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\GetObjectsToCatalogDto;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailBuildingProgressDateDto;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingsDto;
use App\Modules\Catalog\Dto\NewBuilding\GroupedObjectDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingBuildingProgressDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDetailDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Dto\Object\GetNewBuildingComplexDetailObjectDto;
use App\Modules\Catalog\Dto\Object\ObjectDetailDto;
use App\Modules\Catalog\Dto\ObjectDetailPageDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Dto\Type\TypeDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Http\Requests\GetSimilarRequest;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Location\Dto\LocationObjectDto;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use Carbon\Carbon;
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
     * @param GetObjectsToCatalogDto $getObjectsToCatalogDto
     * @param bool $rent
     * @param int $page
     * @param int $perPage
     * @param LocationObjectDto|null $locationObjectDto
     * @param string|null $complexSeo
     * @param int|null $typeOfLayoutId
     * @param bool|null $isNewObjects
     * @param string|null $dealType
     * @return LengthAwarePaginator
     */
    public function getObjectCatalog(
        GetObjectsToCatalogDto $getObjectsToCatalogDto,
        bool                   $rent,
        int                    $page,
        int                    $perPage,
        ?LocationObjectDto     $locationObjectDto = null,
        ?string                $complexSeo = null,
        ?int                   $typeOfLayoutId = null,
        ?bool                  $isNewObjects = null,
        ?string                $dealType = null
    ): LengthAwarePaginator;

//    /**
//     * @param GetNewBuildingsDto $getSubCategoriesDto
//     * @param int $page
//     * @param int $perPage
//     * @return LengthAwarePaginator
//     */
//    public function getNewBuildings(
//        GetNewBuildingsDto $getSubCategoriesDto,
//        bool               $rent,
//        int                $page,
//        int                $perPage,
//        ?LocationObjectDto $locationObjectDto = null
//    ): LengthAwarePaginator;

    /**
     * Возвращает категории с использованием пагинации.
     *
     * @param array<string> $pathParts
     * @param SortFilterEnum $sortType
     * @param array|null $filter
     * @param LocationObjectDto|null $locationObjectDto
     * @param int $page
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getCategoriesByPathNewBuildings(
        array              $pathParts,
        SortFilterEnum     $sortType,
        ?array             $filter,
        ?LocationObjectDto $locationObjectDto = null,
        int                $page,
        int                $perPage
    ): LengthAwarePaginator;

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPath(array $pathParts, ObjectTypeEnum $objectType, null|string $dealType): array;

    public function getCategoryCatalogRentOneDay(): array;

    public function getCategoriesByObjectDealType(ObjectDealTypeEnum $dealTypeEnum): array;

    /**
     * @param string $code
     * @return NewBuildingDetailDto
     */
    public function getNewBuildingComplex(string $code): NewBuildingDetailDto;

    /**
     * @param $newBuildingId
     * @return array
     */
    public function getObjectsByNewBuildingId($newBuildingId): array;

    public function getObjectDetailPage(ObjectTypeEnum $objectType, string $objectCode, array $pathParts): ObjectDetailPageDto;

    public function getSimilarObjects(string $objectSeoUrl, string $type): array;

    public function getNewBuildingComplexDetailObjects(GetNewBuildingComplexDetailObjectDto $getNewBuildingComplexDetailObjectDto): LengthAwarePaginator;

    /**
     * @param string $complexSeoUrl
     * @return array
     */
    public function getComplexDetailObjectsHouseNumbers(string $complexSeoUrl): array;

    /**
     * @param string $complexSeoUrl
     * @param Carbon $dateFrom
     * @param Carbon $dateTo
     * @return NewBuildingBuildingProgressDto[]
     */
    public function getNewBuildingComplexDetailBuildingProgress(string $complexSeoUrl, Carbon $dateFrom, Carbon $dateTo): array;

    public function getNewBuildingComplexDetailBuildingProgressDate(string $complexSeoUrl): GetNewBuildingComplexDetailBuildingProgressDateDto;

    public function getRentOneDayObjects(int $perPage, int $page, SortFilterEnum $sortType, ?array $filters): LengthAwarePaginator;
}
