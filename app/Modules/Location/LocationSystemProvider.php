<?php

namespace App\Modules\Location;

use App\Helpers\FileHelper;
use Illuminate\Support\ServiceProvider;

class LocationSystemProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));
    }
}
