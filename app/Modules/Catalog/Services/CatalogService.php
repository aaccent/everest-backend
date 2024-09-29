<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingsDto;
use App\Modules\Catalog\Dto\NewBuilding\GroupedObjectDTO;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDetailDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Dto\Object\ObjectDetailDto;
use App\Modules\Catalog\Dto\Object\SimmilarObjectDto;
use App\Modules\Catalog\Dto\ObjectDetailPageDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\BreadcrumbHelper;
use App\Modules\Catalog\Http\Requests\GetSimilarRequest;
use App\Modules\Catalog\Http\Requests\GetSimmilarRequest;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Location\Dto\LocationObjectDto;
use App\Modules\Tool\Contracts\Filter\FilterRepositoryContract;
use App\Modules\Tool\Contracts\Filter\FilterServiceContract;
use App\Modules\Tool\Contracts\Tag\TagRepositoryContract;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use App\Modules\Tool\Services\Filter\FilterService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Kalnoy\Nestedset\Collection;

class CatalogService implements CatalogServiceContract
{
    public function __construct(
        public CategoryRepositoryContract    $catalogRepository,
        public ObjectRepositoryContract      $objectRepository,
        public NewBuildingRepositoryContract $newBuildingRepository,
        public FilterServiceContract         $filterService,
        public TagRepositoryContract         $tagRepository,
    )
    {
    }

    /**
     * @return array
     */
    public function getAllCategories(): array
    {
        return $this->catalogRepository->getAllWithCategories();
    }

    /**
     * @param GetSecondaryHousingDto $getSecondaryHousingDto
     * @param int $page
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getObjectCatalog(
        GetSecondaryHousingDto $getSecondaryHousingDto,
        bool                   $rent,
        int                    $page,
        int                    $perPage,
        ?LocationObjectDto     $locationObjectDto = null
    ): LengthAwarePaginator
    {
        $ids = $this->catalogRepository->getSecondaryHousingCatalog(
            objectType: $getSecondaryHousingDto->objectType,
            pathParts: $getSecondaryHousingDto->pathParts
        );

        $objectCategory = $this->catalogRepository->getObjectCategories(
            ids: $ids
        );

        $objectIds = $this->filterService->getObjectWithFilter(
            filters: $getSecondaryHousingDto->filters,
            sortType: $getSecondaryHousingDto->sortType,
            rent: $rent
        )
            ->pluck('id')
            ->toArray();

        $newObjects = array_intersect($objectIds, $objectCategory);

        return $this->objectRepository->getByIds($newObjects, $page, $perPage, $locationObjectDto);
    }


    /**
     * @param GetNewBuildingsDto $getSubCategoriesDto
     * @param bool $rent
     * @param int $page
     * @param int $perPage
     * @param LocationObjectDto|null $locationObjectDto
     * @return array
     */
    public function getNewBuildings(GetNewBuildingsDto $getSubCategoriesDto, bool $rent, int $page, int $perPage, ?LocationObjectDto $locationObjectDto = null,): LengthAwarePaginator
    {
        $ids = $this->catalogRepository->getNewBuildingCatalog(
            pathParts: $getSubCategoriesDto->pathParts
        );

        $objectCategory = $this->catalogRepository->getObjectCategories($ids);

        $newBuildings = $this->filterService->getObjectWithFilter(
            filters: $getSubCategoriesDto->filters,
            sortType: $getSubCategoriesDto->sortType,
            rent: $rent
        )
            ->pluck('id')
            ->toArray();

        $newBuildingsObject = $this->newBuildingRepository->newBuildingsObjects($ids);

        $newBuildingObjectIds = [];

        foreach ($newBuildingsObject as $newBuildingId) {
            $newBuildingObjectIds = array_merge(
                $newBuildingObjectIds, $this->newBuildingRepository->getNewBuildingObjectIds($newBuildingId)
            );
        }

        $allObjectsNewBuildings = array_unique(array_merge($objectCategory, $newBuildingObjectIds));

        $newObjects = array_intersect($newBuildings, $allObjectsNewBuildings);

        return $this->objectRepository->getByIds($newObjects, $page, $perPage, $locationObjectDto);
    }

    /**
     * @param array $pathParts
     * @param SortFilterEnum $sortType
     * @param array|null $filter
     * @param LocationObjectDto|null $locationObjectDto
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPathNewBuildings(
        array              $pathParts,
        SortFilterEnum     $sortType,
        ?array             $filter,
        ?LocationObjectDto $locationObjectDto = null
    ): array
    {
        return $this->catalogRepository->getCategoriesNewBuildingsOrComplex($pathParts, $sortType, $filter, $locationObjectDto);
    }

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPath(array $pathParts): array
    {

        return $this->catalogRepository->getCategories($pathParts);
    }

    public function getCategoriesByObjectDealType(ObjectDealTypeEnum $dealTypeEnum): array
    {
        return $this->catalogRepository->getCategoriesByObjectDealType($dealTypeEnum);
    }

    /**
     * @return array
     */
    public function getCategoryCatalogRentOneDay(): array
    {
        return $this->catalogRepository->getCategoriesByDealTypeShortTermRent();
    }

    /**
     * @param array $pathParts
     * @return NewBuildingDetailDto
     */
    public function getNewBuildingComplex(string $code): NewBuildingDetailDto
    {
        return $this->catalogRepository->getNewBuildingDetailByCode($code);
    }

    /**
     * @param $newBuildingId
     * @return array
     */
    public function getObjectsByNewBuildingId($newBuildingId): array
    {
        return $this->newBuildingRepository->getObjectsByNewBuildingId($newBuildingId);
    }

    public function getComplexCharacteristics(int $complexId): array
    {
        return $this->newBuildingRepository->getComplexCharacteristics($complexId);
    }

    public function getObjectDetailPage(ObjectTypeEnum $objectType, string $objectCode, array $pathParts): ObjectDetailPageDto
    {
        $object = $this->objectRepository->getObjectBySeoUrl($objectCode);

        $gallery = $this->objectRepository->getObjectGalleryByObjectId($object->id);

        $characteristics = $this->objectRepository->getCharacteristics($object->id);

        return new ObjectDetailPageDto(
            breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbsWithObject($objectType, $pathParts, $objectCode),
            object: $object,
            gallery: $gallery,
            characteristics: $characteristics
        );
    }

    public function getSimilarObjects(string $objectSeoUrl, string $type): array
    {
        return $this->objectRepository->getObjectsBySimilar($objectSeoUrl, $type);
    }
}
