<?php

namespace App\Modules\Notification\Jobs;

use App\Modules\Notification\Contracts\Sms\SmsServiceContract;
use App\Modules\Notification\Contracts\Sms\SmsSystemContract;
use App\Modules\Notification\Dto\Sms\SendSmsDto;
use App\Modules\Notification\Enum\SmsSystemEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SmsSendJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public SendSmsDto         $smsDto,
        public ?SmsSystemContract $data,
    )
    {
        $this->onConnection('database');
        $this->onQueue('send_sms_job');
    }

    public function handle(
        SmsServiceContract $smsServiceContract
    ): void
    {
        $system = SmsSystemEnum::getByPriority();

        if (!is_null($this->data)) {
            $system = $this->data->getSystemEnum();
        }

        $smsServiceContract->send(
            smsSendDto: $this->smsDto,
            system: $system,
        );
    }
}
