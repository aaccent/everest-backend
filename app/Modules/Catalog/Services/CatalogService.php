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
use App\Modules\Catalog\Dto\Object\SimilarObjectDto;
use App\Modules\Catalog\Dto\ObjectDetailPageDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\BreadcrumbHelper;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Tool\Contracts\Filter\FilterRepositoryContract;
use App\Modules\Tool\Contracts\Filter\FilterServiceContract;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Services\Filter\FilterService;
use Kalnoy\Nestedset\Collection;

class CatalogService implements CatalogServiceContract
{
    public function __construct(
        public CategoryRepositoryContract    $catalogRepository,
        public ObjectRepositoryContract      $objectRepository,
        public NewBuildingRepositoryContract $newBuildingRepository,
        public FilterServiceContract         $filterService,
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
     * @return array<ObjectDto>
     */
    public function getObjectCatalog(GetSecondaryHousingDto $getSecondaryHousingDto): array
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
        )
            ->pluck('id')
            ->toArray();

        $newObjects = array_intersect($objectIds, $objectCategory);

        return $this->objectRepository->getByIds($newObjects);
    }


    /**
     * @param GetNewBuildingsDto $getSubCategoriesDto
     * @return array
     */
    public function getNewBuildings(GetNewBuildingsDto $getSubCategoriesDto): array
    {
        $ids = $this->catalogRepository->getNewBuildingCatalog(
            pathParts: $getSubCategoriesDto->pathParts
        );

        $objectCategory = $this->catalogRepository->getObjectCategories($ids);

        $newBuildings = $this->filterService->getObjectWithFilter(
            filters: $getSubCategoriesDto->filters,
            sortType: $getSubCategoriesDto->sortType,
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

        return $this->objectRepository->getByIds($newObjects);
    }

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPathNewBuildings(array $pathParts): array
    {
        return $this->catalogRepository->getCategoriesNewBuildings($pathParts);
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

//    public function getSimilarObjects(ObjectModel $object): array
//    {
//
//        $priceRangePercentage = 0.1;
//        $areaRangePercentage = 0.1;
//
//        $minPrice = $object->price - ($object->price * $priceRangePercentage);
//        $maxPrice = $object->price + ($object->price * $priceRangePercentage);
//
//        $minArea = $object->min_area - ($object->min_area * $areaRangePercentage);
//        $maxArea = $object->min_area + ($object->min_area * $areaRangePercentage);
//

//
//        return $similarObjects->map(function (ObjectModel $similarObject) {
//            return new SimilarObjectDto(
//                id: $similarObject->id,
//                name: $similarObject->name,
//                price: $similarObject->price,
//                minArea: $similarObject->min_area,
//                mainImagePath: $similarObject->main_img_path,
//            );
//        });
//    }
    public function getSimilarObjects(ObjectModel $object): array
    {
        $priceRangePercentage = 0.1;
        $areaRangePercentage = 0.1;

        $minPrice = $object->price - ($object->price * $priceRangePercentage);
        $maxPrice = $object->price + ($object->price * $priceRangePercentage);

        $minArea = $object->min_area - ($object->min_area * $areaRangePercentage);
        $maxArea = $object->min_area + ($object->min_area * $areaRangePercentage);

        $similarObjects = ObjectModel::query()
            ->where('id', '!=', $object->id)
            ->whereBetween('price', [$minPrice, $maxPrice])
            ->whereBetween('min_area', [$minArea, $maxArea])
            ->take(5)
            ->get();

        return $similarObjects->map(function (ObjectModel $similarObject) {
            return new ObjectDetailDto(
                $similarObject->id,
                $similarObject->h1,
                $similarObject->name,
                $similarObject->description,
                $similarObject->main_img_path,
                $similarObject->address,
                $similarObject->text,
                $similarObject->publication_time,
                $similarObject->price_per_metre,
                $similarObject->price,
            );
        })->toArray();
    }
}
