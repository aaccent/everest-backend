<?php

namespace App\Providers;

use App\Modules\Filter\Models\CustomField\CustomField;
use App\Modules\Tool\Observers\CustomFieldObserver;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        CustomField::observe(CustomFieldObserver::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        JsonResource::withoutWrapping();
    }
}
