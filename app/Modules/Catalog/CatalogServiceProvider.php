<?php

namespace App\Modules\Catalog;

use App\Helpers\FileHelper;
use App\Modules\Catalog\Contracts\CatalogRepositoryContract;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Repositories\CatalogRepository;
use App\Modules\Catalog\Repositories\ObjectRepository;
use App\Modules\Catalog\Services\CatalogService;
use Illuminate\Support\ServiceProvider;

class CatalogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CatalogRepositoryContract::class, CatalogRepository::class);
        $this->app->bind(CatalogServiceContract::class, CatalogService::class);
        $this->app->bind(ObjectRepositoryContract::class, ObjectRepository::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));
        $this->loadRoutesFrom(path: __DIR__ . '/routes.php');
    }
}
