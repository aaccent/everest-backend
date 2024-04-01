<?php

namespace App\Modules\Notification\Repositories\Sms;

use App\Modules\Notification\Contracts\Sms\SmsRepositoryContract;
use App\Modules\Notification\Dto\Sms\SmsDto;
use App\Modules\Notification\Models\Sms;

class SmsRepository implements SmsRepositoryContract
{
    public function create(SmsDto $dto): SmsDto
    {
        return Sms::query()
            ->create([
                "phone" => $dto->phone,
                "message" => $dto->message,
                "system" => $dto->smsSystem->value,
                "code" => $dto->code,
                "response_message" => $dto->responseMessage,
                "user_id" => $dto->userId ?? null,
            ])->toDto();
    }
}
