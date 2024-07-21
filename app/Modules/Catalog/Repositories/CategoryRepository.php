<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Dto\Category2Dto;
use App\Modules\Catalog\Dto\CategoryDto;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\TypeDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\CatalogHelper;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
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
                categories: $type['categories']->map(function ($category) {
                    return new CategoryDto(
                        id: $category['id'],
                        iconPath: $category['icon_url'],
                        name: $category['name'],
                        code: $category['seo_url'],
                        seoTitle: $category['seo_title'] ?? null,
                        seoDescription: $category['seo_description'] ?? null,
                        typeId: $category['type_id']
                    );
                })->toArray()
            );
        })->toArray();
    }

    /**
     * @return array<int>
     */
    public function getSecondaryHousingCatalog(array $pathParts): array
    {
        $categories = Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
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

    public function getObjectCategories(array $ids): array
    {
        return ObjectCategory::query()
            ->whereIn('category_id', $ids)
            ->get()
            ->pluck('object_id')
            ->toArray();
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

    public function getNewBuildingCatalogComplexesCategory(array $pathParts): array
    {
        $categories = Category::query()
            ->where('seo_url', 'complexes')
            ->get()
            ->pluck('id')
            ->toArray();

        if (empty($categories)) {
            return [];
        }

        $newBuildingQuery = NewBuilding::query()
            ->whereIn('category_id', $categories);

        if (isset($pathParts[0])) {
            if ($pathParts[0] === '') {
                $newBuildingQuery->get();
            } else {
                $newBuildingQuery->where('code', $pathParts[1] ?? $pathParts[0]);
            }
        }

        return $newBuildingQuery->get()->pluck('id')->toArray();
    }

    public function getCategoriesComplex(array $pathParts)
    {
        $categories = Category::query()
            ->where('seo_url', 'complexes')
            ->get()
            ->pluck('id')
            ->toArray();

        if (empty($categories)) {
            return [];
        }

        return NewBuilding::query()
            ->whereIn('category_id', $categories)
            ->when(isset($pathParts[0]) && $pathParts[0] == '', function ($query) {
                $query->get();
            })
            ->when(isset($pathParts[0]) && $pathParts[0] !== '', function ($queryPart) use ($pathParts) {
                $queryPart->where('code', $pathParts[1] ?? $pathParts[0]);
            })
            ->get()
            ->toArray();
    }

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesNewBuildings(array $pathParts): array
    {
        return Category::query()
            ->where('type_id', ObjectTypeEnum::NEW_BUILDING->value)
            ->whereNull('parent_id')
            ->when(isset($pathParts[0]) && $pathParts[0] == '', function ($query) {
                return $query->get();
            })
            ->when(isset($pathParts[0]) && $pathParts[0] !== '', function ($query) use ($pathParts) {
                return $query->where('seo_url', $pathParts[1] ?? $pathParts[0])->get();
            })
            ->map(function (Category $category) {
                return new CategoryWithSubCategoryDto(
                    id: $category->id,
                    name: $category->name,
                    seoTitle: $category->seo_title,
                    seoDescription: $category->seo_description,
                    seoUrl: $category->seo_url,
                    typeId: $category->type_id,
                    count: CatalogHelper::getCountCategories($category->id),
                    subCategories: $category->children->map(function (Category $category) {
                        return $category->toDto();
                    })->toArray()
                );
            })
            ->toArray();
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
            ->map(function (Category $category) {
                return new CategoryWithSubCategoryDto(
                    id: $category->id,
                    name: $category->name,
                    seoTitle: $category->seo_title,
                    seoDescription: $category->seo_description,
                    seoUrl: $category->seo_url,
                    typeId: $category->type_id,
                    count: CatalogHelper::getCountCategories($category->id),
                    subCategories: $category->children->map(function (Category $category) {
                        return $category->toDto();
                    })->toArray(),
                );
            })
            ->toArray();
    }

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

    public function getByTypeAndId(ObjectTypeEnum $typeEnum, string $url): CategoryDto
    {
        $category = Category::query()
            ->where('type_id', $typeEnum)
            ->where('seo_url', $url)
            ->first();

        if (is_null($category)) {
            throw new NotFoundHttpException();
        }

        return $category->toDto();
    }

    public function getCountCategories(int $categoryId): int
    {
        return ObjectCategory::query()
            ->where('category_id', $categoryId)
            ->count();
    }
}
