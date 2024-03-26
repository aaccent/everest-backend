<?php

use App\Modules\Account\Http\Controllers\AuthenticationController;
use Illuminate\Support\Facades\Route;

Route::group([
        'prefix' => 'api/v1/auth',
        'as' => 'account.auth.',
        'middleware' => ['api'],
    ], function () {
        Route::post('/sign-in', [AuthenticationController::class, 'authentication'])
            ->name('authentication');

        Route::post('/logout', [AuthenticationController::class, 'logout'])
            ->name('logout');

        Route::post('/sing-up', [AuthenticationController::class, 'registration'])
            ->name('registration');
    });
