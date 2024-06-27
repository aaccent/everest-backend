<?php

namespace App\Modules\Notification\Services\Sms;

use App\Modules\Notification\Contracts\Sms\SmsRepositoryContract;
use App\Modules\Notification\Contracts\Sms\SmsServiceContract;
use App\Modules\Notification\Dto\Sms\SendSmsDto;
use App\Modules\Notification\Dto\Sms\SmsDto;
use App\Modules\Notification\Enum\SmsSystemEnum;

class SmsService implements SmsServiceContract
{
    public function __construct(
        private readonly SmsRepositoryContract $smsRepository
    )
    {
    }

    public function send(SendSmsDto $smsSendDto, SmsSystemEnum $system): SmsDto
    {
         $smsDto = $system->getSystemService($smsSendDto);

         return $this->smsRepository->create($smsDto);
    }
}
