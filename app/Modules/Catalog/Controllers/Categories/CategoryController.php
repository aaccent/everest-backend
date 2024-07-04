<?php

namespace App\Modules\Catalog\Controllers\Categories;

use AdvancedJsonRpc\Request;
use App\Http\Controllers\Controller;
use App\Modules\Catalog\Models\Category\Category;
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
        $categories = Category::query()
            ->where('type_id', 4)
            ->get();

        return response()->json($categories);
    }

}
