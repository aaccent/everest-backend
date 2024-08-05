<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Dto\CategoryDto;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\NewBuilding\GroupedObjectDTO;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDetailDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Dto\Type\TypeDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\CatalogHelper;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Type\Type;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CategoryRepository implements CategoryRepositoryContract
{
    /**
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
                seoTitle: $type['seo_url'],
                seoDescription: $type['seo_description'],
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
     * @return array<int>
     */
    public function getSecondaryHousingCatalog(ObjectTypeEnum $objectType, array $pathParts): array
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
     * @param array $pathParts
     * @return array
     */
    public function getNewBuildingCatalog(array $pathParts): array
    {
        $categories = Category::query()
            ->where('type_id', ObjectTypeEnum::NEW_BUILDING->value)
            ->when(isset($pathParts[0]) && $pathParts[0] == '', function ($query) {
                $query->get();
            })
            ->when(isset($pathParts[0]) && $pathParts[0] !== '', function ($queryPart) use ($pathParts) {
                $queryPart->where('seo_url', $pathParts[1] ?? $pathParts[0]);
            })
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

    public function newBuildingsObjects(array $ids): array
    {
        return NewBuilding::query()
            ->whereIn('category_id', $ids)
            ->get()
            ->pluck('id')
            ->toArray();
    }

    public function getNewBuildingObjectIds(int $newBuildingId): array
    {
        return NewBuildingList::query()
            ->where('new_building_id', $newBuildingId)
            ->pluck('object_id')
            ->toArray();
    }

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesNewBuildings(array $pathParts): array
    {
        if (isset($pathParts[0]) && $pathParts[0] === 'complexes') {
            return $this->getComplexes();
        }

        return $this->getCategoriesWithSubCategoriesNewBuilding($pathParts);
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
     * @return array
     */
    private function getComplexes(): array
    {
        $category = Category::query()
            ->where('seo_url', 'complexes')
            ->where('type_id', ObjectTypeEnum::NEW_BUILDING->value)
            ->first();

        if (!$category) {
            return [];
        }

        $newBuildings = NewBuilding::query()
            /** @phpstan-ignore-next-line */
            ->where('category_id', $category->id)
            ->with(['objects'])
            ->get();

        return $newBuildings->map(function ($newBuilding) {
            $objects = $newBuilding->objects->map(function ($object) {
                return new ObjectDto(
                    id: $object->id,
                    name: $object->name,
                    seoUrl: $object->seo_url,
                    minArea: $object->min_area,
                    typeObject: $object->type_object,
                    description: $object->description,
                    price: $object->price,
                    priceDiscount: $object->price_discount,
                    userId: null,
                    mainImagePath: $object->main_img_path,
                    publicationTime: $object->publication_time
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
                objects: $objects
            );
        })->toArray();
    }

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategories(array $pathParts): array
    {
        return Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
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
                    imagePath: null,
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

    public function getCategoriesByObjectDealType(ObjectDealTypeEnum $dealTypeEnum): array
    {
        return $this->getCategoriesAllRent($dealTypeEnum);
    }

    /**
     * @return array
     */
//    TODO: проверить правильно ли выводит
    private function getCategoriesAllRent(ObjectDealTypeEnum $dealType): array
    {
        $query1 = Category::query()
            ->join('catalog.object_category as oc', 'catalog.categories.id', '=', 'oc.category_id')
            ->join('catalog.objects as o', 'oc.object_id', '=', 'o.id')
            ->where('o.deal_type', $dealType)
            ->select('catalog.categories.*')
            ->distinct();

        $query2 = Category::query()
            ->join('catalog.new_buildings as nb', 'catalog.categories.id', '=', 'nb.category_id')
            ->join('catalog.new_building_list as nbl', 'nb.id', '=', 'nbl.new_building_id')
            ->join('catalog.objects as o', 'nbl.object_id', '=', 'o.id')
            ->where('o.deal_type', $dealType)
            ->select('catalog.categories.*')
            ->distinct();

        $categoriesOnSale = $query1->union($query2)->get();

        /** @phpstan-ignore-next-line */
        $categoriesOnSaleDtos = $categoriesOnSale->map(function (Category $category) {
            return $category->toDto();
        })->toArray();

        // Step 2: Get all types with their associated categories
        $types = Type::with('categories')->get();

        // Combine the results
        return $types->map(function ($type) use ($categoriesOnSaleDtos) {
            $categories = $type['categories']->map(function ($category) {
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

            // Merge categories on sale with the type's categories
            $allCategories = array_merge($categories, $categoriesOnSaleDtos);

            return new TypeDTO(
                id: $type['id'],
                iconPath: $type['icon_url'],
                name: $type['name'],
                seoTitle: $type['seo_url'],
                seoDescription: $type['seo_description'],
                seoKeywords: $type['seo_keywords'],
                seoUrl: $type['seo_url'],
                categories: $allCategories,
            );
        })->toArray();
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
                seoTitle: $type['seo_url'],
                seoDescription: $type['seo_description'],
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
     * @param array $pathParts
     * @return NewBuildingDto
     */
    public function getNewBuildingByCode(array $pathParts): NewBuildingDetailDto
    {
        $newBuilding = NewBuilding::where('code', $pathParts)->first();

        if (is_null($newBuilding)) {
            throw new NotFoundHttpException('New building not found.');
        }

        return $newBuilding->toDetailDto();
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
                            return [
                                'image_path' => !is_null($image->image_path) ? Storage::disk('s3')->url($image->image_path) : null,
                            ];
                        })->toArray(),
                    ];
                })->toArray()
            );
        })->values()->toArray();

    }


}
