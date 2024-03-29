<?php

namespace App\Modules\Logger\Services;

use App\Modules\Logger\Contracts\TelegramLoggerRepositoryContract;
use App\Modules\Logger\Contracts\TelegramLoggerServiceContract;
use App\Modules\Logger\Enum\TelegramLoggerTypeEnum;

readonly class TelegramLoggerService implements TelegramLoggerServiceContract
{
    public function __construct(
        private readonly TelegramLoggerRepositoryContract $loggerRepository
    )
    {
    }

    public function sendLogTelegram(TelegramLoggerTypeEnum $loggerTypeEnum, string $message, string $parseMode = 'Markdown'): bool
    {
       return $this->loggerRepository->sendLogTelegram(
            loggerTypeEnum: $loggerTypeEnum,
            message: $message,
            parseMode: $parseMode
       );
    }

}
