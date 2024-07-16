<?php

namespace App\Modules\Tool;

use App\Helpers\FileHelper;
use App\Modules\Tool\Contracts\Feedback\FeedbackRepositoryContract;
use App\Modules\Tool\Contracts\Feedback\FeedbackServiceContract;
use App\Modules\Tool\Repositories\FeedbackRepository;
use App\Modules\Tool\Services\FeedbackService;
use Illuminate\Support\ServiceProvider;

class ToolServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(abstract: FeedbackService::class, concrete: FeedbackServiceContract::class);
        $this->app->bind(abstract: FeedbackRepository::class, concrete: FeedbackRepositoryContract::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(path:__DIR__. '/routes.php');
        $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));
    }
}
