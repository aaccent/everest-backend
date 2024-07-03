<?php

namespace App\Modules\Catalog\Controllers\Categories;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Models\Category\Category;

class CategoryController extends Controller
{
    public function getAllCategories()
    {
        $categories = Category::all()->toTree();

        return response()->json($categories);

    }

}
