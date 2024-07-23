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

    //получить все категории Каталога продажа + объекты
    Route::post('/categories-sale', [CategoryController::class, 'getCategoriesSale'])
        ->name('get-categories-sale');

    //получить все категории Каталога аренда + объекты
    Route::post('/categories-rent', [CategoryController::class, 'getCategoriesRent'])
        ->name('get-categories-rent');


    Route::get('/secondary-housing', [CategoryController::class, 'getSecondaryHousing'])
        ->name('get-secondary-housing');
});
