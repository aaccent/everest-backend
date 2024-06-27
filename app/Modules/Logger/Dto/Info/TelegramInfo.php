<?php

namespace App\Modules\Logger\Dto\Info;

use App\Modules\Logger\Contracts\TelegramLoggerDataContract;
use App\Modules\Logger\Enum\TelegramLoggerTypeEnum;

class TelegramInfo implements TelegramLoggerDataContract
{
    public function __construct(
        public ?string $message,
    )
    {
    }

    public function getType(): TelegramLoggerTypeEnum
    {
        return TelegramLoggerTypeEnum::INFO;
    }


    public function getMessage(): string
    {
        return
            "Ответ: $this->message \n";
    }

    public function getParseType(): string
    {
        return 'markdown';
    }
}
