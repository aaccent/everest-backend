<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Dto\CategoryDto;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\NewBuilding\GroupedObjectDTO;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDetailDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Dto\Object\ObjectGalleryDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Dto\Type\TypeDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\CatalogHelper;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
use App\Modules\Location\Dto\LocationObjectDto;
use App\Modules\Tool\Contracts\Filter\FilterRepositoryContract;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CategoryRepository implements CategoryRepositoryContract
{
    public function __construct(
//        Костыль(нельзя вызыввать в репозитории другие репозитории)
        private FilterRepositoryContract $filterRepository
    )
    {
    }

    /**
     * Получает все типы с их категориями и возвращает массив DTO объектов.
     *
     * @return array
     */
    public function getAllWithCategories(): array
    {
        $types = Type::with('categories')->get();

        return $types->map(function ($type) {
            return new TypeDTO(
                id: $type['id'],
                iconPath: $type['icon_url'],
                name: $type['name'],
                title: $type['seo_url'],
                description: $type['seo_description'],
                seoKeywords: $type['seo_keywords'],
                seoUrl: $type['seo_url'],
                categories: $type['categories']->map(function ($category) {
                    return new CategoryDto(
                        id: $category['id'],
                        iconPath: $category['icon_url'],
                        name: $category['name'],
                        code: $category['seo_url'],
                        seoTitle: $category['seo_title'] ?? null,
                        seoDescription: $category['seo_description'] ?? null,
                        typeId: $category['type_id'],
                        count: CatalogHelper::getCountCategories($category['id']),
                    );
                })->toArray(),
            );
        })->toArray();
    }

    /**
     *
     *
     * @return array<int>
     */
    public function getCategoriesIdByType(ObjectTypeEnum $objectType, array $pathParts): array
    {
        $categories = Category::query()
            ->where('type_id', $objectType->value)
            ->when(isset($pathParts[0]) && $pathParts[0] == '', function ($query) {
                $query->get();
            })
            ->when(isset($pathParts[0]) && $pathParts[0] !== '', function ($queryPart) use ($pathParts) {
                $queryPart->where('seo_url', $pathParts[1] ?? $pathParts[0]);
            })
            ->with('children')
            ->get();

        return $this->getAllIds($categories);
    }

    /**
     * @param array $ids
     * @return array
     */
    public function getObjectCategories(array $ids): array
    {
        return ObjectCategory::query()
            ->whereIn('category_id', $ids)
            ->get()
            ->pluck('object_id')
            ->toArray();
    }

    public function getByTypeAndCode(ObjectTypeEnum $typeEnum, string $code): ?Category
    {
        return Category::where('type_id', $typeEnum->value)
            ->where('seo_url', $code)
            ->first();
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
    public function getCategoriesNewBuildingsOrComplex(
        array              $pathParts,
        SortFilterEnum     $sortType,
        ?array             $filter,
        ?LocationObjectDto $locationObjectDto = null,
        int                $page,
        int                $perPage
    ): LengthAwarePaginator
    {
        if (isset($pathParts[0]) && $pathParts[0] === 'complexes') {
            return $this->getComplexes($sortType, $filter, $locationObjectDto, $page, $perPage);
        }

        return $this->getCategoriesWithSubCategoriesNewBuilding($pathParts); // Этот метод пока оставляем без изменений
    }

    /**
     * @param array $pathParts
     * @return array
     */
    private function getCategoriesWithSubCategoriesNewBuilding(array $pathParts): array
    {
        $query = Category::query()
            ->where('type_id', ObjectTypeEnum::NEW_BUILDING->value)
            ->whereNull('parent_id');

        if (isset($pathParts[0])) {
            if ($pathParts[0] === '') {
                $categories = $query->get();
            } else {
                $categories = $query->where('seo_url', $pathParts[1] ?? $pathParts[0])->get();
            }
        } else {
            $categories = $query->get();
        }
        /** @phpstan-ignore-next-line */
        return $categories->map(function (Category $category) {
            return new CategoryWithSubCategoryDto(
                id: $category->id,
                name: $category->name,
                description: $category->seo_description,
                seoUrl: $category->seo_url,
                type: $category->type_id,
                imagePath: null,
                /** @phpstan-ignore-next-line */
                subCategories: $category->children->map(function (Category $category) {
                    return $category->toDto();
                })->toArray(),
            );
        })->toArray();
    }

    /**
     * @param SortFilterEnum $sortType
     * @param array|null $filter
     * @param LocationObjectDto|null $locationObjectDto
     * @param int $page
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    private function getComplexes(
        SortFilterEnum     $sortType,
        ?array             $filter,
        ?LocationObjectDto $locationObjectDto = null,
        int                $page,
        int                $perPage
    ): LengthAwarePaginator
    {
        $category = Category::query()
            ->where('seo_url', 'complexes')
            ->where('type_id', ObjectTypeEnum::NEW_BUILDING->value)
            ->first();

        if (!$category) {
            return new LengthAwarePaginator([], 0, $perPage, $page);
        }

        $ids = [];
        if (!is_null($filter)) {
            $ids = $this->filterRepository->getObjectsByFilter(
                data: $filter,
                sortType: $sortType,
                customFieldInstanceEnum: CustomFieldInstanceEnum::COMPLEX
            )->pluck('id')->toArray();
        }

        $newBuildingsQuery = NewBuilding::query()
            ->when($ids, function (Builder $query) use ($ids) {
                $query->whereIn('id', $ids);
            })
            ->where('category_id', $category->id)
            ->with(['objects'])
            ->when(!is_null($locationObjectDto), function ($query) use ($locationObjectDto) {
                $query->selectRaw("
                *,
                (6371 * acos(cos(radians(?))
                * cos(radians(latitude))
                * cos(radians(longitude) - radians(?))
                + sin(radians(?))
                * sin(radians(latitude)))) AS distance",
                    [$locationObjectDto->latitude, $locationObjectDto->longitude, $locationObjectDto->latitude]
                )
                    ->whereRaw("(6371 * acos(cos(radians(?))
                * cos(radians(latitude))
                * cos(radians(longitude) - radians(?))
                + sin(radians(?))
                * sin(radians(latitude)))) < ?",
                        [$locationObjectDto->latitude, $locationObjectDto->longitude, $locationObjectDto->latitude, $locationObjectDto->radius]
                    );
            });

        $newBuildings = $newBuildingsQuery->paginate($perPage, ['*'], 'page', $page);

        $newBuildings->getCollection()->transform(function ($newBuilding) {
            $objects = $newBuilding->objects->map(function ($object) {
                return new ObjectDto(
                    id: $object->id,
                    name: $object->name,
                    seoUrl: $object->seo_url,
                    minArea: $object->min_area,
                    typeObject: $object->type_object,
                    category: $object->categories->first()?->seo_url ?? '',
                    description: $object->description,
                    price: $object->price,
                    priceDiscount: $object->price_discount,
                    h1: $object->h1,
                    userId: null,
                    mainImagePath: $object->main_img_path,
                    publicationTime: $object->publication_time,
                    complexName: null
                );
            })->toArray();

            return new NewBuildingDto(
                id: $newBuilding->id,
                name: $newBuilding->name,
                code: $newBuilding->code,
                main_img: $newBuilding->main_img,
                description: $newBuilding->description,
                developer_logo: $newBuilding->developer_logo,
                presentation_link: $newBuilding->presentation_link,
                objects: $objects,
                tags: null,
                status: $newBuilding->status,
                latitude: $newBuilding->latitude,
                longitude: $newBuilding->longitude,
                minPrice: $newBuilding->min_price,
            );
        });

        return $newBuildings;
    }

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategories(array $pathParts, ObjectTypeEnum $objectType): array
    {
        return Category::query()
            ->where('type_id', $objectType->value)
            ->whereNull('parent_id')
            ->when(isset($pathParts[0]) && $pathParts[0] == '', function ($query) {
                $query->get();
            })
            ->when(isset($pathParts[0]) && $pathParts[0] !== '', function ($queryPart) use ($pathParts) {
                $queryPart->where('seo_url', $pathParts[1] ?? $pathParts[0]);
            })
            ->get()
            /** @phpstan-ignore-next-line */
            ->map(function (Category $category) {
                return new CategoryWithSubCategoryDto(
                    id: $category->id,
                    name: $category->name,
                    description: $category->seo_description,
                    seoUrl: $category->seo_url,
                    type: $category->type_id,
                    imagePath: $category->icon_url,
                    /** @phpstan-ignore-next-line */
                    subCategories: $category->children->map(function (Category $category) {
                        return $category->toDto();
                    })->toArray()
                );
            })
            ->toArray();
    }

    /**
     * @param $categories
     * @return array
     */
    private function getAllIds($categories)
    {
        $ids = [];

        foreach ($categories as $category) {
            array_push($ids, $category->id);

            if ($category->children !== null && $category->children->isNotEmpty()) {
                $ids = array_merge($ids, $this->getAllIds($category->children));
            }
        }

        return $ids;
    }


    /**
     * @param ObjectTypeEnum $typeEnum
     * @param string $url
     * @return CategoryDto
     */
    public function getByTypeAndId(ObjectTypeEnum $typeEnum, string $url): CategoryDto
    {
        $category = Category::query()
            ->where('type_id', $typeEnum)
            ->where('seo_url', $url)
            ->first();

        if (is_null($category)) {
            throw new NotFoundHttpException();
        }
        /** @var Category $category */
        return $category->toDto();
    }

    /**
     * @param int $categoryId
     * @return int
     */
    public function getCountCategories(int $categoryId): int
    {
        return Category::query()
            ->where('id', $categoryId)
            ->count();
    }

    /**
     * @param int $categoryId
     * @return int
     */
    public function getCountObjectByCategory(int $categoryId): int
    {
        $objectCategoryCount = ObjectCategory::query()
            ->where('category_id', $categoryId)
            ->count();

        $newBuildingCount = NewBuilding::query()
            ->where('category_id', $categoryId)
            ->count();

        return $objectCategoryCount + $newBuildingCount;
    }


    public function getCategoriesByObjectDealType(ObjectDealTypeEnum $dealTypeEnum): array
    {
        return $this->getCategorieByDealType($dealTypeEnum);
    }

    /**
     * @return TypeDto[]
     */
//    TODO: проверить правильно ли выводит
    private function getCategorieByDealType(ObjectDealTypeEnum $dealType): array
    {

        return Category::whereHas('objects', function ($objectsQuery) use ($dealType) {
            $objectsQuery->where('deal_type', $dealType);
        })->get()->map(function ($category) {
            return new CategoryDto(
                id: $category['id'],
                iconPath: $category['icon_url'],
                name: $category['name'],
                code: $category['seo_url'],
                seoTitle: $category['seo_title'] ?? null,
                seoDescription: $category['seo_description'] ?? null,
                typeId: $category['type_id'],
                count: CatalogHelper::getCountCategories($category['id']),
            );
        })->toArray();


//        $objectCategoryTable = (new ObjectCategory())->getTable();
//        $objectTable = (new ObjectModel())->getTable();
//        $categoryTable = (new Category())->getTable();
//        $typeTable = (new Type())->getTable();
//
//        return Type::query()
//            ->select([
//                "$typeTable.id as type_id",
//                "$typeTable.icon_url as type_icon_path",
//                "$typeTable.name as type_name",
//                "$typeTable.seo_url as type_seo_url",
//                "$typeTable.seo_description as type_seo_description",
//                "$typeTable.seo_keywords as type_seo_keywords",
//                "$typeTable.seo_url as type_seo_url",
//                "$categoryTable.*"
//
//            ])
//            ->join("$categoryTable", "$categoryTable.type_id", "$typeTable.id")
//            ->join("$objectCategoryTable", "$objectCategoryTable.category_id", "$categoryTable.id")
//            ->join("$objectTable", "$objectTable.id", "$objectCategoryTable.object_id")
//            ->where("$objectTable.deal_type", "=", $dealType)
//            ->distinct()
//            ->get()
//            ->groupBy("type_id")
//            ->map(function ($types) {
//                $type = $types->first();
//                /** @var Object $type */
//                return new TypeDto(
//                    id: $type->type_id,
//                    iconPath: $type->type_icon_path,
//                    name: $type->type_name,
//                    title: $type->type_seo_url,
//                    description: $type->type_seo_description,
//                    seoKeywords: $type->type_seo_keywords,
//                    seoUrl: $type->type_seo_url,
//                    categories: $types->map(function ($category) {
//                        return new CategoryDto(
//                            id: $category->id,
//                            iconPath: $category->icon_url,
//                            name: $category->name,
//                            code: $category->seo_url,
//                            seoTitle: $category->seo_title ?? null,
//                            seoDescription: $category->seo_description ?? null,
//                            typeId: ObjectTypeEnum::from($category->type_id),
//                            count: CatalogHelper::getCountCategories($category['id']),
//                        );
//                    })->toArray(),
//                );
//            })->toArray();
    }

    /**
     * @return array
     */
    public function getCategoriesByDealTypeShortTermRent(): array
    {
        $shortTermRentQuery = Category::query()
            ->join('catalog.object_category as oc', 'catalog.categories.id', '=', 'oc.category_id')
            ->join('catalog.objects as o', 'oc.object_id', '=', 'o.id')
            ->where('o.deal_type', ObjectDealTypeEnum::RENT)
            ->where('o.short_term_rent', true)
            ->select('catalog.categories.*')
            ->distinct();

        $shortTermRentCategories = $shortTermRentQuery->get();

        $shortTermRentCategoryDtos = $shortTermRentCategories->map(function (Category $category) {
            return $category->toDto();
        })->toArray();

        $types = Type::with('categories')->get();

        return $types->map(function ($type) use ($shortTermRentCategoryDtos) {
            $typeCategoryDtos = $type['categories']->map(function ($category) {
                return new CategoryDto(
                    id: $category['id'],
                    iconPath: $category['icon_url'],
                    name: $category['name'],
                    code: $category['seo_url'],
                    seoTitle: $category['seo_title'] ?? null,
                    seoDescription: $category['seo_description'] ?? null,
                    typeId: $category['type_id'],
                    count: CatalogHelper::getCountCategories($category['id']),
                );
            })->toArray();

            $allCategories = array_merge($typeCategoryDtos, $shortTermRentCategoryDtos);

            return new TypeDTO(
                id: $type['id'],
                iconPath: $type['icon_url'],
                name: $type['name'],
                title: $type['seo_url'],
                description: $type['seo_description'],
                seoKeywords: $type['seo_keywords'],
                seoUrl: $type['seo_url'],
                categories: $allCategories,
            );
        })->toArray();
    }


    public function getObjectCountByType(int $typeId): int
    {
        $objectCategoryTable = (new ObjectCategory())->getTable();
        $categoryTable = (new Category())->getTable();

        return Category::query()
            ->where('type_id', $typeId)
            ->join($objectCategoryTable, "$objectCategoryTable.category_id", "=", "$categoryTable.id")
            ->count();
    }

    /**
     * @param string $code
     * @return NewBuildingDetailDto
     */
    public function getNewBuildingDetailByCode(string $code): NewBuildingDetailDto
    {
        $newBuilding = NewBuilding::where('code', $code)->first();

        if (is_null($newBuilding)) {
            throw new NotFoundHttpException('New building not found.');
        }

        return new NewBuildingDetailDto(
            id: $newBuilding->id,
            name: $newBuilding->name,
            h1: $newBuilding->h1,
            address: $newBuilding->address,
            title: $newBuilding->title,
            text: $newBuilding->text,
            code: $newBuilding->code,
            main_img: $newBuilding->main_img,
            description: $newBuilding->description,
            developerLogo: $newBuilding->developer_logo,
            presentationLink: $newBuilding->presentation_link,
            latitude: $newBuilding->latitude,
            longitude: $newBuilding->longitude,
            minPrice: $newBuilding->objects->min('price'),
            status: $newBuilding->status,
        );
    }

    public function getNewBuildingByCode(array $pathParts): NewBuildingDto
    {
        $newBuilding = NewBuilding::where('code', $pathParts)->first();

        if (is_null($newBuilding)) {
            throw new NotFoundHttpException('New building not found.');
        }

        return $newBuilding->toDto();
    }

    /**
     * Get objects by new building ID
     *
     * @param int $newBuildingId
     * @return array
     */
    public function getObjectsByNewBuildingId(int $newBuildingId): array
    {
        $objects = NewBuildingList::query()
            ->where('new_building_id', $newBuildingId)
            ->with('object.gallery')
            ->get()
            ->pluck('object');

        $groupedByHouseNumber = $objects->groupBy('house_number');

        return $groupedByHouseNumber->map(function ($group) {
            return new GroupedObjectDTO(
                objects: $group->map(function ($object) {
                    return [
                        'id' => $object->id,
                        'title' => $object->title,
                        'h1' => $object->h1,
                        'seoUrl' => $object->seo_url,
                        'name' => $object->name,
                        'min_area' => $object->min_area,
                        'description' => $object->description,
                        'price' => $object->price,
                        'price_discount' => $object->price_discount,
                        'type_object' => $object->type_object,
                        'main_img_path' => $object->main_img_path,
                        'deal_type' => $object->deal_type,
                        'house_number' => $object->house_number,
                        'section' => $object->section,
                        'gallery' => $object->gallery->map(function ($image) {
                            return !is_null($image->image_path) ? Storage::disk('s3')->url($image->image_path) : null;
                        })->toArray(),
                    ];
                })->toArray()
            );
        })->toArray();

    }

    public function getGalleryByObjectId(int $objectId): array
    {
        return ObjectGallery::query()
            ->where('object_id', $objectId)
            ->pluck('image_path')
            ->map(function ($gallery) {
                return !is_null($gallery) ? Storage::disk('s3')->url($gallery) : null;
            })
            ->toArray();

    }
    public function getCountImagesWithoutFirsts(int $objectId, int $count): int
    {
        return ObjectGallery::query()
            ->where('object_id', $objectId)
            ->skip($count)
            ->get()
            ->count();
    }
}
