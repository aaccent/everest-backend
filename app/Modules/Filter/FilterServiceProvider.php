<?php

namespace App\Modules\Filter;

use App\Helpers\FileHelper;
use Illuminate\Support\ServiceProvider;

class FilterServiceProvider extends ServiceProvider
{
    public function register(): void
    {

    }

    public function boot(): void
    {
       $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));
    }
}
