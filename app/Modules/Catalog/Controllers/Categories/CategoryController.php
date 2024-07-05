<?php

namespace App\Modules\Catalog\Controllers\Categories;

use AdvancedJsonRpc\Request;
use App\Http\Controllers\Controller;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Resources\Category\CategoryCollection;

class CategoryController extends Controller
{
    public function getAllCategories()
    {
        $categories = Category::whereNull('parent_id')
            ->with('children')
            ->get();

        return new CategoryCollection($categories);
    }

    public function getSecondaryHousing()
    {
        $path = '/kvartiua/kvartiry-odnakomnatnye';
//        $path = '/kvartiua';

        $pathParts = explode('/', ltrim($path, '/'));

        $categories = Category::query()
            ->when(!isset($pathParts[0]), function ($query) {
                $query->whereNull('parent_id');
            })
            ->when(isset($pathParts[0]), function ($queryPart) use ($pathParts) {
                $queryPart->where('seo_url', isset($pathParts[1]) ? $pathParts[1] : $pathParts[0]);
            })
            ->with('children')
            ->get();


        $ids = $this->getAllIds($categories);

        $objectCategory = ObjectCategory::query()
            ->whereIn('category_id', $ids)
            ->get()
            ->pluck('object_id')
            ->toArray();

        $objects = ObjectModel::query()
            ->whereIn('id', $objectCategory)
            ->get();

        return response()->json($objects);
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
