<?php

namespace App\Modules\Notification\Dto\Sms;

use App\Modules\Notification\Enum\SmsSystemEnum;

class SmsDto
{
    public function __construct(
        public string               $phone,
        public string               $message,
        public SmsSystemEnum|string $smsSystem,
        public int                  $code,
        public ?string              $userId,
        public ?string              $responseMessage,
    )
    {
    }
}
