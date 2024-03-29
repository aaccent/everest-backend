<?php

namespace App\Modules\Logger\Contracts;

use App\Modules\Logger\Enum\TelegramLoggerTypeEnum;

interface TelegramLoggerRepositoryContract
{
    public function sendLogTelegram(TelegramLoggerTypeEnum $loggerTypeEnum, string $message, string $parseMode): bool;
}
