<?php

use App\Modules\Catalog\Http\Controllers\Categories\CategoryController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'api/v1/catalog',
    'as' => 'catalog.',
    'middleware' => ['api'],
], function () {

    Route::get('/all-categories', [CategoryController::class, 'getAllCategories'])
    ->name('get-all-categories');

    Route::post('/new-buildings', [CategoryController::class, 'getNewBuildings'])
        ->name('get-new-building-sub-category');

    Route::post('/new-buildings/complexes', [CategoryController::class, 'getNewBuildingsComplexes'])
        ->name('get-new-building-complexes');

    Route::get('/secondary-housing', [CategoryController::class, 'getSecondaryHousing'])
        ->name('get-secondary-housing');
});
