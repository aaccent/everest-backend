<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\CatalogRepositoryContract;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Type\Type;
use Illuminate\Database\Eloquent\Collection;

class CatalogRepository implements CatalogRepositoryContract
{

    public function getAllWithCategories(): Collection
    {
        return Type::with('categories')->get();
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

    private function getAllIds($categories)
    {
        $ids = [];

        foreach ($categories as $category) {
            array_push($ids, $category->id);

            if ($category->children->isNotEmpty()) {
                $ids = array_merge($ids, $this->getAllIds($category->children));
            }
        }

        return $ids;
    }
}
