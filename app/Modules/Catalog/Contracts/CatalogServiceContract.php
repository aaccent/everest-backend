<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\Category2Dto;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\GetObjectsToCatalogDto;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingsDto;
use App\Modules\Catalog\Dto\NewBuilding\GroupedObjectDTO;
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
     * @return LengthAwarePaginator
     */
    public function getObjectCatalog(
        GetObjectsToCatalogDto $getObjectsToCatalogDto,
        bool                   $rent,
        int                    $page,
        int                    $perPage,
        ?LocationObjectDto     $locationObjectDto = null,
        ?string                $complexSeo = null,
        ?int                   $typeOfLayoutId = null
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
     * @param array $pathParts
     * @return array
     */
    public function getCategoriesByPathNewBuildings(
        array              $pathParts,
        SortFilterEnum     $sortType,
        ?array             $filter,
        ?LocationObjectDto $locationObjectDto = null
    ): array;

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPath(array $pathParts, ObjectTypeEnum $objectType): array;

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

    public function getSimilarObjects(string $objectSeoUrl, string $type): array;

    public function getNewBuildingComplexDetailObjects(GetNewBuildingComplexDetailObjectDto $getNewBuildingComplexDetailObjectDto): LengthAwarePaginator;

    /**
     * @param string $newBuildingSeoUrl
     * @return array
     */
    public function getNewBuildingComplexDetailObjectsHouseNumbers(string $newBuildingSeoUrl): array;

    /**
     * @param string $complexSeoUrl
     * @param Carbon $dateFrom
     * @param Carbon $dateTo
     * @return NewBuildingBuildingProgressDto[]
     */
    public function getNewBuildingComplexDetailBuildingProgress(string $complexSeoUrl, Carbon $dateFrom, Carbon $dateTo): array;
}
