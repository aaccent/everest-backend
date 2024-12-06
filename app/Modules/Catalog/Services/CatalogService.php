<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Contracts\NewBuilding\ComplexRepositoryContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\GetObjectsToCatalogDto;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailBuildingProgressDateDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingBuildingProgressDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDetailDto;
use App\Modules\Catalog\Dto\Object\GetNewBuildingComplexDetailObjectDto;
use App\Modules\Catalog\Dto\Object\GetObjectsByNewBuildingIdByOrderDto;
use App\Modules\Catalog\Dto\ObjectDetailPageDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\BreadcrumbHelper;
use App\Modules\Filter\Contracts\Filter\FilterServiceContract;
use App\Modules\Location\Dto\LocationObjectDto;
use App\Modules\Tool\Contracts\Tag\TagRepositoryContract;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class CatalogService implements CatalogServiceContract
{
    public function __construct(
        public CategoryRepositoryContract $catalogRepository,
        public ObjectRepositoryContract   $objectRepository,
        public ComplexRepositoryContract  $newBuildingRepository,
        public FilterServiceContract      $filterService,
        public TagRepositoryContract      $tagRepository,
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
    ): LengthAwarePaginator
    {
        $ids = $this->catalogRepository->getCategoriesIdByType(
            objectType: $getObjectsToCatalogDto->objectType,
            pathParts: $getObjectsToCatalogDto->pathParts
        );

        $objectCategory = $this->catalogRepository->getObjectCategories(
            ids: $ids
        );

        $newBuildingsObject = $this->newBuildingRepository->newBuildingsObjects($ids);

        $objectIds = $this->filterService->getObjectWithFilter(
            filters: $getObjectsToCatalogDto->filters,
            sortType: $getObjectsToCatalogDto->sortType,
            rent: $rent
        )
            ->pluck('id')
            ->toArray();

        $newBuildingObjectIds = [];

        //TODO рефакторинг

        foreach ($newBuildingsObject as $newBuildingId) {
            $newBuildingObjectIds = array_merge(
                $newBuildingObjectIds, $this->newBuildingRepository->getNewBuildingObjectIds($newBuildingId)
            );
        }


        if (!empty($getObjectsToCatalogDto->pathParts)) {
            $allObjectsNewBuildings = array_unique(array_merge($objectCategory, $newBuildingObjectIds));

            $newObjects = array_intersect($objectIds, $allObjectsNewBuildings);
        } else {
            $newObjects = [$objectIds];
        }

        if (!is_null($complexSeo)) {
            $complex = $this->newBuildingRepository->getByCode($complexSeo);

            $complexId = $complex->id;
        } else {
            $complexId = null;
        }
        return $this->objectRepository->getByIds($newObjects, $page, $perPage, $locationObjectDto, $complexId, $typeOfLayoutId, $getObjectsToCatalogDto->objectType, $isNewObjects, $dealType);
    }

    /**
     * @param array $pathParts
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
    ): LengthAwarePaginator
    {
        return $this->catalogRepository->getCategoriesNewBuildingsOrComplex($pathParts, $sortType, $filter, $locationObjectDto, $page, $perPage);
    }

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPath(array $pathParts, ObjectTypeEnum $objectType, null|string $dealType): array
    {
        return $this->catalogRepository->getCategories($pathParts, $objectType, $dealType);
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
     * @param string $code
     * @return NewBuildingDetailDto
     */
    public function getComplexBySeo(string $code): NewBuildingDetailDto
    {
        return $this->catalogRepository->getComplexDetailByCode($code);
    }

    /**
     * @param $newBuildingId
     * @return array
     */
    public function getObjectsCountByComplexId($newBuildingId): int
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


        $characteristics = $this->objectRepository->getCharacteristics($object->id, $objectType->value);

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

    public function getNewBuildingComplexDetailObjects(GetNewBuildingComplexDetailObjectDto $getNewBuildingComplexDetailObjectDto): LengthAwarePaginator
    {
        $objectIds = $this->filterService->getObjectWithFilter(
            filters: $getNewBuildingComplexDetailObjectDto->filters
        );

        $complex = $this->newBuildingRepository->getByCode($getNewBuildingComplexDetailObjectDto->newBuildingSeoUrl);

        return $this->objectRepository->getObjectsByNewBuildingIdByOrder(
            new GetObjectsByNewBuildingIdByOrderDto(
                complexId: $complex->id,
                houseNumber: $getNewBuildingComplexDetailObjectDto->houseNumber,
                objectIds: $objectIds->pluck('id')
                    ->toArray(),
                perPage: $getNewBuildingComplexDetailObjectDto->perPage,
                page: $getNewBuildingComplexDetailObjectDto->page,
                sortWord: $getNewBuildingComplexDetailObjectDto->objectSortEnum,
                orderBy: $getNewBuildingComplexDetailObjectDto->orderBy,
                filters: $getNewBuildingComplexDetailObjectDto->filters
            )
        );
    }

    /**
     * @param string $complexSeoUrl
     * @return array
     */
    public function getComplexDetailObjectsHouseNumbers(string $complexSeoUrl): array
    {
        $complex = $this->newBuildingRepository->getByCode($complexSeoUrl);

        return $this->objectRepository->getComplexDetailObjectsHouseNumbers($complex->id);
    }

    /**
     * @param string $complexSeoUrl
     * @param Carbon $dateFrom
     * @param Carbon $dateTo
     * @return NewBuildingBuildingProgressDto[]
     */
    public function getNewBuildingComplexDetailBuildingProgress(string $complexSeoUrl, Carbon $dateFrom, Carbon $dateTo): array
    {
        $newBuilding = $this->newBuildingRepository->getByCode($complexSeoUrl);

        return $this->newBuildingRepository->getNewBuildingComplexDetailBuildingProgress($newBuilding->id, $dateFrom, $dateTo);
    }

    public function getNewBuildingComplexDetailBuildingProgressDate(string $complexSeoUrl): GetNewBuildingComplexDetailBuildingProgressDateDto
    {
        $newBuilding = $this->newBuildingRepository->getByCode($complexSeoUrl);

        return $this->newBuildingRepository->getNewBuildingComplexDetailBuildingProgressDate($newBuilding->id);
    }

    /**
     * @return array
     */
    public function getRentOneDayObjects(int $perPage, int $page, SortFilterEnum $sortType, ?array $filters): LengthAwarePaginator
    {
        $objectIds = $this->filterService->getObjectWithFilter(
            filters: $filters,
            sortType: $sortType,
        )->pluck('id')
            ->toArray();

        $objects = $this->objectRepository->getRentOneDayObjects(
            perPage: $perPage, page: $page, objectIds: $objectIds
        );

        return $objects;
    }
}



