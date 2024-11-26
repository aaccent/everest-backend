<?php

use App\Modules\Catalog\Http\Controllers\Categories\CategoryController;
use App\Modules\Tool\Http\Controllers\ContentController;
use App\Modules\Tool\Http\Controllers\FeedBackController;
use App\Modules\Tool\Http\Controllers\FilterController;
use Illuminate\Support\Facades\Route;
use App\Modules\Tool\Http\Controllers\ContactController;

Route::group([
    'prefix' => 'api/v1/feedback',
    'as' => 'feedback.',
    'middleware' => ['api'],
], function () {
    Route::post('/', [FeedbackController::class, 'send'])
        ->name('send');

    Route::get('/', [FeedbackController::class, 'getBranch'])
        ->name('get');
});


Route::group([
    'prefix' => 'api/v1/info',
    'as' => 'info.',
    'middleware' => ['api'],
], function () {
    Route::get('/get-new-buildings', [ContentController::class, 'getNewBuildings'])
        ->name('get-new-buildings');

    Route::get('/new-buildings-banner', [ContentController::class, 'getNewBuildingsComplexBanner'])
        ->name('get-new-buildings-banner');

    Route::get('/new-objects', [ContentController::class, 'getNewObjects'])
        ->name('get-new-objects');

    Route::get('/similar', [CategoryController::class, 'getSimilar'])
        ->name('get-object');

    Route::get('/service-banner', [ContentController::class, 'getServiceBanner'])
        ->name('get-service-banner');

    Route::post('/nearby-complexes', [ContentController::class, 'getNearbyComplexObjectsByLocation'])
        ->name('get-nearby-new-buildings');

    Route::get('/bonuses', [ContentController::class, 'getBonuses'])->name('get-bonuses');

    Route::get('/exclusive-offers', [ContentController::class, 'getExclusiveOffers'])->name('get-exclusive-offers');

    Route::get('/documents-by-complex/{complexCode}', [ContentController::class, 'getDocumentsByComplexCode'])->name('get-documents-by-complex');

});

Route::group([
    'prefix' => 'api/v1/filter',
    'as' => 'filter.',
    'middleware' => ['api'],
], function () {
    Route::get('/', [FilterController::class, 'getFilterBySlug'])
        ->name('get-filter-by-slug');

    Route::get('/complex', [FilterController::class, 'getComplexFilters'])
        ->name('get-complex-filters');

    Route::get('/complex/main', [FilterController::class, 'getComplexDetailFilters'])
        ->name('get-complex-details-filters');

    Route::get('/{objectType}', [FilterController::class, 'getFilters'])
        ->name('get');

    Route::get('/{objectType}/main', [FilterController::class, 'getMainFilters'])
        ->name('get-main');

});

Route::group([
    'prefix' => 'api/v1/location',
    'as' => 'location.',
    'middleware' => ['api'],
], function () {
    Route::post('/country/{countryId}', [ContentController::class, 'getCities'])
        ->name('get-cities');

});

Route::group(['prefix' => 'api/v1/contacts',
    'as' => 'contact.',
    'middleware' => ['api'],
], function () {
    Route::get('/{cityId}', [ContactController::class, 'getContactByCity'])->name('get-contacts-by-city');
});


