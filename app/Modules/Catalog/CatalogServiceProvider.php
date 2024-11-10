<?php

namespace App\Modules\Catalog;

use App\Helpers\FileHelper;
use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Contracts\NewBuilding\ComplexRepositoryContract;
use App\Modules\Catalog\Contracts\ComplexServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Contracts\Type\TypeRepositoryContract;
use App\Modules\Catalog\Contracts\Type\TypeServiceContract;
use App\Modules\Catalog\Contracts\TypeOfLayoutRepositoryContract;
use App\Modules\Catalog\Repositories\CategoryRepository;
use App\Modules\Catalog\Repositories\NewBuilding\ComplexRepository;
use App\Modules\Catalog\Repositories\ObjectRepository;
use App\Modules\Catalog\Repositories\TypeOfLayoutRepository;
use App\Modules\Catalog\Repositories\TypeRepository;
use App\Modules\Catalog\Services\CatalogService;
use App\Modules\Catalog\Services\ComplexService;
use App\Modules\Catalog\Services\TypeService;
use Illuminate\Support\ServiceProvider;

class CatalogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CategoryRepositoryContract::class, CategoryRepository::class);
        $this->app->bind(CatalogServiceContract::class, CatalogService::class);

        $this->app->bind(ObjectRepositoryContract::class, ObjectRepository::class);

        $this->app->bind(TypeRepositoryContract::class, TypeRepository::class);

        $this->app->bind(ComplexRepositoryContract::class, ComplexRepository::class);

        $this->app->bind(TypeServiceContract::class, TypeService::class);

        $this->app->bind(TypeOfLayoutRepositoryContract::class, TypeOfLayoutRepository::class);
        $this->app->bind(ComplexServiceContract::class, ComplexService::class);

    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));
        $this->loadRoutesFrom(path: __DIR__ . '/routes.php');
    }
}
