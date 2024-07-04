<?php

namespace App\Modules\Catalog\Controllers\Categories;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Models\Category\Category;

class CategoryController extends Controller
{
    public function getAllCategories()
    {
        $categories = Category::all();

        return response()->json($categories);

    }

    public function getSecondaryHousing()
    {
        $categories = Category::query()
            ->where('type_id', 4)
            ->get();

        return response()->json($categories);
    }

}
