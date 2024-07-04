<?php

namespace App\Modules\Catalog;

use App\Helpers\FileHelper;
use Illuminate\Support\ServiceProvider;

class CatalogServiceProvider extends ServiceProvider
{
    public function register(): void
    {

    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));
        $this->loadRoutesFrom(path: __DIR__ . '/routes.php');
    }
}
