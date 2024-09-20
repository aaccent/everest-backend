<?php

namespace App\Modules\Location;

use App\Helpers\FileHelper;
use App\Modules\Location\Contracts\CityRepositoryContract;
use App\Modules\Location\Contracts\CountryRepositoryContract;
use App\Modules\Location\Repositories\CityRepository;
use App\Modules\Location\Repositories\CountryRepository;
use Illuminate\Support\ServiceProvider;

class LocationSystemProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(abstract: CityRepositoryContract::class, concrete: CityRepository::class);
        $this->app->bind(abstract: CountryRepositoryContract::class, concrete: CountryRepository::class);  //
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));
    }
}
