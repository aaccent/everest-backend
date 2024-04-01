<?php

namespace App\Modules\Notification\Contracts\Sms;

use App\Modules\Notification\Dto\Sms\SendSmsDto;
use App\Modules\Notification\Dto\Sms\SmsDto;
use App\Modules\Notification\Enum\SmsSystemEnum;

interface SmsSystemContract
{
    public function getSystemEnum(): SmsSystemEnum;

    public function getBaseUrl(): string;

    public function send(SendSmsDto $dto): SmsDto;
}
