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

    Route::get('/new-buildings', [CategoryController::class, 'getNewBuildings'])
        ->name('get-new-building-sub-category');

    Route::get('/new-building-complex-detail', [CategoryController::class, 'getNewBuildingComplexDetail'])
        ->name('get-new-building-complex-detail');

    //получить все категории Каталога продажа + объекты
    Route::get('/categories-sale', [CategoryController::class, 'getCategoriesSale'])
        ->name('get-categories-sale');

    //получить все категории Каталога аренда + объекты
    Route::get('/categories-rent', [CategoryController::class, 'getCategoriesRent'])
        ->name('get-categories-rent');

    Route::get('/categories-rent-one-day', [CategoryController::class, 'getCategoriesRentOneDayRent'])
        ->name('get-categories-rent-one-day');

    Route::get('/secondary-housing', [CategoryController::class, 'getSecondaryHousing'])
        ->name('get-secondary-housing');

    // Переделать добавить название роута

});
