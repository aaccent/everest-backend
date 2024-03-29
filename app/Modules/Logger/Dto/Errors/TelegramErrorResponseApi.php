<?php

namespace App\Modules\Logger\Dto\Errors;

use App\Modules\Logger\Contracts\TelegramLoggerDataContract;
use App\Modules\Logger\Enum\TelegramLoggerTypeEnum;

readonly class TelegramErrorResponseApi implements TelegramLoggerDataContract
{
    public function __construct(
        public string  $url,
        public int     $code,
        public ?string $request,
        public ?string $response,
        public ?string $method,
    )
    {
    }

    public function getType(): TelegramLoggerTypeEnum
    {
        return TelegramLoggerTypeEnum::ERROR_RESPONSE_API;
    }


    public function getMessage(): string
    {
        return
            "Делали запрос: ```$this->url```\n" .
            "Код ответа: $this->code\n" .
            "Тело запроса: ```$this->request```\n" .
            "Ответ системы: $this->response\n" .
            "Метод: $this->method";
    }

    public function getParseType(): string
    {
        return 'markdown';
    }
}
