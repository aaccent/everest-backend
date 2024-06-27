<?php

namespace App\Modules\Notification\Dto\Sms;

class SendSmsDto
{
    public function __construct(
        public string   $phone,
        public string   $message,
    )
    {
    }
}
