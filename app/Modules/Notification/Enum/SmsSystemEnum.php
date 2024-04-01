<?php

namespace App\Modules\Notification\Enum;

use App\Modules\Notification\Dto\Sms\SendSmsDto;
use App\Modules\Notification\Dto\Sms\SmsDto;
use App\Modules\Notification\Services\Sms\Systems\SmsRu;
use Exception;

enum SmsSystemEnum: string
{
    case SMS_RU = "sms_ru";

    public function priority(): int
    {
        return match ($this) {
            self::SMS_RU => 1,
            default => throw new Exception('Ничего нет'),
        };
    }

    public static function getByPriority(): self
    {
        $systems = self::cases();

        usort($systems, function ($a, $b) {
            return $a->priority() - $b->priority();
        });

        return $systems[0];
    }

    public function getSystemService(SendSmsDto $dto): SmsDto
    {
        return match ($this) {
            self::SMS_RU => (new SmsRu())->send($dto),
        };
    }
}
