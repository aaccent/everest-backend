<?php

namespace App\Modules\Logger\Repositories;

use App\Modules\Logger\Contracts\TelegramLoggerRepositoryContract;
use App\Modules\Logger\Enum\TelegramLoggerTypeEnum;
use Illuminate\Support\Facades\Http;
use Throwable;

readonly class TelegramLoggerRepository implements TelegramLoggerRepositoryContract
{
    public function sendLogTelegram(TelegramLoggerTypeEnum $loggerTypeEnum, string $message, string $parseMode = 'Markdown'): bool
    {
        try {
            $credentials = $loggerTypeEnum->getCredentials();

            Http::post($this->getUrl($credentials->botToken), [
                'chat_id' => $credentials->chatId,
                'text' => $message,
                'parse_mode' => $parseMode,
            ]);

            return true;
        } catch (Throwable) {
            return false;
        }

    }

    private function getUrl(string $token): string
    {
        return 'https://api.telegram.org/bot' . $token . '/sendMessage';
    }

}
