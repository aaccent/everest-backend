<?php

namespace App\Modules\Logger\Dto;

class TelegramCredoDto
{
    public function __construct(
        public string $chatId,
        public string $botToken
    )
    {
    }
}
