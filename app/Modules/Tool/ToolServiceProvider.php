<?php

namespace App\Modules\Tool;

use App\Helpers\FileHelper;
use App\Modules\Filter\Contracts\CustomField\CustomFieldRepositoryContract;
use App\Modules\Filter\Contracts\Filter\CategoryFieldRepositoryContact;
use App\Modules\Filter\Contracts\Filter\FilterRepositoryContract;
use App\Modules\Filter\Contracts\Filter\FilterServiceContract;
use App\Modules\Filter\Repositories\CategoryFieldRepository;
use App\Modules\Filter\Repositories\CustomFieldRepository;
use App\Modules\Filter\Repositories\FilterRepository;
use App\Modules\Filter\Services\FilterService;
use App\Modules\Tool\Commands\UpdateCustomFieldAnswersCommand;
use App\Modules\Tool\Contracts\Contact\ContactRepositoryContact;
use App\Modules\Tool\Contracts\Contact\ContactServiceContract;
use App\Modules\Tool\Contracts\Content\ContentServiceContract;
use App\Modules\Tool\Contracts\Feedback\FeedbackRepositoryContract;
use App\Modules\Tool\Contracts\Feedback\FeedbackServiceContract;
use App\Modules\Tool\Contracts\Tag\TagRepositoryContract;
use App\Modules\Tool\Repositories\ContactRepository;
use App\Modules\Tool\Repositories\FeedbackRepository;
use App\Modules\Tool\Repositories\TagRepository;
use App\Modules\Tool\Services\ContactService;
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


        $this->app->bind(abstract: TagRepositoryContract::class, concrete: TagRepository::class);

        $this->app->bind(abstract: ContactServiceContract::class, concrete: ContactService::class);
        $this->app->bind(abstract: ContactRepositoryContact::class, concrete: ContactRepository::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(path:__DIR__. '/routes.php');
        $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));

        $this->commands([
            UpdateCustomFieldAnswersCommand::class
        ]);
    }
}
