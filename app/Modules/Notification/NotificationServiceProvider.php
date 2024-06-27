<?php

namespace App\Modules\Notification;

use App\Helpers\FileHelper;
use App\Modules\Notification\Contracts\Mail\MailRepositoryContract;
use App\Modules\Notification\Contracts\Mail\MailServiceContract;
use App\Modules\Notification\Contracts\Sms\SmsRepositoryContract;
use App\Modules\Notification\Contracts\Sms\SmsServiceContract;
use App\Modules\Notification\Repositories\Mail\MailRepository;
use App\Modules\Notification\Repositories\Sms\SmsRepository;
use App\Modules\Notification\Services\Mail\MailService;
use App\Modules\Notification\Services\Sms\SmsService;
use Illuminate\Support\ServiceProvider;

class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(abstract: MailServiceContract::class, concrete: MailService::class);
        $this->app->bind(abstract: MailRepositoryContract::class, concrete: MailRepository::class);

        $this->app->bind(abstract: SmsServiceContract::class, concrete: SmsService::class);
        $this->app->bind(abstract: SmsRepositoryContract::class, concrete: SmsRepository::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(FileHelper::getMigrationPaths(dir: __DIR__ . '/database/migrations'));

        $this->mergeConfigFrom(path: __DIR__ . '/configs/sms-config.php', key: 'sms-config');
    }
}
