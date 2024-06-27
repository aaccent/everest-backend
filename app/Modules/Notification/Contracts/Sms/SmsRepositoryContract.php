<?php

namespace App\Modules\Notification\Contracts\Sms;

use App\Modules\Notification\Dto\Sms\SmsDto;

interface SmsRepositoryContract
{
    public function create(SmsDto $dto): SmsDto;
}
