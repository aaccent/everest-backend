<?php

namespace App\Modules\Notification\Contracts\Sms;

use App\Modules\Notification\Dto\Sms\SendSmsDto;
use App\Modules\Notification\Dto\Sms\SmsDto;
use App\Modules\Notification\Enum\SmsSystemEnum;

interface SmsServiceContract
{
    public function send(SendSmsDto $smsSendDto, SmsSystemEnum $system): SmsDto;
}
