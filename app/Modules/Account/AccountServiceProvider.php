<?php

namespace App\Modules\Account;

use App\Helpers\FileHelper;
use Illuminate\Http\FileHelpers;
use Illuminate\Support\ServiceProvider;

class AccountServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(path:__DIR__. '/routes.php');
        $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));
    }
}
