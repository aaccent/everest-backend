<?php

namespace App\Modules\Logger\Enum;

use App\Modules\Logger\Dto\TelegramCredoDto;

enum TelegramLoggerTypeEnum: string
{
    case ERROR_RESPONSE_API = 'error_response_api';
    case INFO = 'info';
    case DEPLOY = 'deploy';
    case TEST = 'TEST';

    public function getCredentials(): TelegramCredoDto
    {
        return new TelegramCredoDto(
            chatId: config('telegram-chat-config.'. $this->value),
            botToken: config('telegram-bot-config.bot')
        );
    }
}
