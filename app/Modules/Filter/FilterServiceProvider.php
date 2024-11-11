<?php

namespace App\Modules\Filter;

use App\Helpers\FileHelper;
use App\Modules\Filter\Contracts\CustomField\CustomFieldRepositoryContract;
use App\Modules\Filter\Contracts\Filter\CategoryFieldRepositoryContact;
use App\Modules\Filter\Contracts\Filter\FilterRepositoryContract;
use App\Modules\Filter\Contracts\Filter\FilterServiceContract;
use App\Modules\Filter\Repositories\CategoryFieldRepository;
use App\Modules\Filter\Repositories\CustomFieldRepository;
use App\Modules\Filter\Repositories\FilterRepository;
use App\Modules\Filter\Services\FilterService;
use Illuminate\Support\ServiceProvider;

class FilterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(abstract: FilterServiceContract::class, concrete: FilterService::class);
        $this->app->bind(abstract: CategoryFieldRepositoryContact::class, concrete: CategoryFieldRepository::class);
        $this->app->bind(abstract: FilterRepositoryContract::class, concrete: FilterRepository::class);
        $this->app->bind(abstract: CustomFieldRepositoryContract::class, concrete: CustomFieldRepository::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));
    }
}
