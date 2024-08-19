<?php

use App\Modules\Catalog\Http\Controllers\Categories\CategoryController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'api/v1/catalog',
    'as' => 'catalog.',
    'middleware' => ['api'],
], function () {
    Route::get('/new-buildings', [CategoryController::class, 'getNewBuildings'])
        ->name('get-new-building-sub-category');

    Route::get('/new-building-complex-detail', [CategoryController::class, 'getNewBuildingComplexDetail'])
        ->name('get-new-building-complex-detail');

//    Route::get('/{typeObject}', [CategoryController::class, 'getCatalog'])
//        ->name('get-catalog');

    Route::get('/{typeObject}/{object}', [CategoryController::class, 'getObject'])
        ->name('get-object');
    Route::get('/{object}', [CategoryController::class, 'getSimilarObjects'])
        ->name('similar-object');
});

Route::group([
    'prefix' => 'api/v1/category',
    'as' => 'category.',
    'middleware' => ['api'],
], function () {
    Route::get('{dealType?}', [CategoryController::class, 'getAllCategories'])
        ->name('get-all-categories');

//    //получить все категории Каталога продажа + объекты
//    Route::get('/{dealType}', [CategoryController::class, 'getCategoriesSale'])
//        ->name('get-categories-sale');
//
//    //получить все категории Каталога аренда + объекты
//    Route::get('/{dealType}', [CategoryController::class, 'getCategoriesRent'])
//        ->name('get-categories-rent');
});
