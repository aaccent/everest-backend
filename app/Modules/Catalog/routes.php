<?php

use App\Modules\Catalog\Http\Controllers\Categories\CategoryController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'api/v1/catalog',
    'as' => 'catalog.',
    'middleware' => ['api'],
], function () {
    Route::post('/complexes', [CategoryController::class, 'getNewBuildingComplexes'])
        ->name('get-new-building-sub-category');

    Route::post('/complexes/{complexCode}', [CategoryController::class, 'getNewBuildingComplexDetail'])
        ->name('get-new-building-complex-detail');

    Route::post('/rent_one_day', [CategoryController::class, 'getRentOneDayObjects'])
        ->name('get-rent-one-day-objects');

    Route::post('/{typeObject}', [CategoryController::class, 'getCatalog'])
        ->name('get-catalog');

    Route::post('/{typeObject}/{object}', [CategoryController::class, 'getObject'])
        ->name('get-object');
});

Route::group([
    'prefix' => 'api/v1/catalog/complexes',
    'as' => 'complex.',
    'middleware' => ['api'],
], function () {
    Route::post('/{complexCode}/objects', [CategoryController::class, 'getComplexDetailObjects'])
        ->name('get-new-building-complex-detail-objects');

    Route::post('/{complexCode}/layouts', [CategoryController::class, 'getComplexDetailLayoutTypes'])
        ->name('get-new-building-complex-layout-types');

    Route::post('/{complexCode}/building-progress', [CategoryController::class, 'getComplexBuildingProgress'])
        ->name('get-new-building-complex-detail');

    Route::get('/{complexCode}/building-progress/date', [CategoryController::class, 'getComplexBuildingProgressDate'])
        ->name('get-new-building-complex-detail-date');
});

Route::group([
    'prefix' => 'api/v1/category',
    'as' => 'category.',
    'middleware' => ['api'],
], function () {
    Route::get('/', [CategoryController::class, 'getAllCategories'])
        ->name('get-all-categories');

    Route::get('{dealType}', [CategoryController::class, 'getCategoriesByType'])
        ->name('get-all-categories-by-type');
});


