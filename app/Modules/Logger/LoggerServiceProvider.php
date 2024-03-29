<?php

namespace App\Modules\Logger;

use App\Modules\Logger\Contracts\TelegramLoggerRepositoryContract;
use App\Modules\Logger\Contracts\TelegramLoggerServiceContract;
use App\Modules\Logger\Repositories\TelegramLoggerRepository;
use App\Modules\Logger\Services\TelegramLoggerService;
use Illuminate\Support\ServiceProvider;

class LoggerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(abstract: TelegramLoggerRepositoryContract::class, concrete: TelegramLoggerRepository::class);
        $this->app->bind(abstract: TelegramLoggerServiceContract::class, concrete: TelegramLoggerService::class);
    }

    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/configs/telegram-bot-config.php');
        $this->mergeConfigFrom(__DIR__ . '/configs/telegram-chat-config.php');
    }
}
