<?php

namespace App\Modules\Logger\Helpers;


use App\Modules\Logger\Contracts\TelegramLoggerDataContract;
use App\Modules\Logger\Jobs\TelegramSendLogJob;
use Illuminate\Support\Facades\Log;
use Throwable;

class LoggerHelper
{
    public static function log(TelegramLoggerDataContract $loggerData): void
    {
        try {
            dispatch(new TelegramSendLogJob(
                data: $loggerData,
            ));
        } catch (Throwable $exception) {
            Log::error($exception->getMessage(), $exception->getTrace());
        }
    }
}
