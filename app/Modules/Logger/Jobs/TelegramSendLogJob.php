<?php

namespace App\Modules\Logger\Jobs;

use App\Modules\Logger\Contracts\TelegramLoggerDataContract;
use App\Modules\Logger\Contracts\TelegramLoggerServiceContract;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class TelegramSendLogJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public TelegramLoggerDataContract $data
    )
    {
        $this->onConnection('database');
        $this->onQueue('send_telegram_job');
    }

    public function handle(
         TelegramLoggerServiceContract $loggerServiceContract
    ): void
    {
        $loggerServiceContract->sendLogTelegram(
            loggerTypeEnum: $this->data->getType(),
            message: $this->data->getMessage(),
            parseMode: $this->data->getParseType()
        );
    }
}
