<?php

namespace App\Modules\Logger\Contracts;

use App\Modules\Logger\Enum\TelegramLoggerTypeEnum;

interface TelegramLoggerDataContract
{
    public function getType(): TelegramLoggerTypeEnum;

    public function getMessage(): string;

    public function getParseType(): string;
}
