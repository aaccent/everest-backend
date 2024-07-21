<?php

namespace App\Modules\Tool;

use App\Helpers\FileHelper;
use App\Modules\Tool\Contracts\Content\ContentServiceContract;
use App\Modules\Tool\Contracts\Feedback\FeedbackRepositoryContract;
use App\Modules\Tool\Contracts\Feedback\FeedbackServiceContract;
use App\Modules\Tool\Repositories\FeedbackRepository;
use App\Modules\Tool\Services\ContentService;
use App\Modules\Tool\Services\FeedbackService;
use Illuminate\Support\ServiceProvider;

class ToolServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(abstract: FeedbackServiceContract::class, concrete: FeedbackService::class);
        $this->app->bind(abstract: FeedbackRepositoryContract::class, concrete: FeedbackRepository::class);

        $this->app->bind(abstract: ContentServiceContract::class, concrete: ContentService::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(path:__DIR__. '/routes.php');
        $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));
    }
}
