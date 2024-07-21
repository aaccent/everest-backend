<?php

use App\Modules\Account\Http\Controllers\AuthenticationController;
use App\Modules\Tool\Http\Controllers\FeedBackController;
use Illuminate\Support\Facades\Route;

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
