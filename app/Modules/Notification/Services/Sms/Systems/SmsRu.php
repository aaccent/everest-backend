<?php

namespace App\Modules\Notification\Services\Sms\Systems;

use App\Modules\Notification\Contracts\Sms\SmsSystemContract;
use App\Modules\Notification\Dto\Sms\SendSmsDto;
use App\Modules\Notification\Dto\Sms\SmsDto;
use App\Modules\Notification\Enum\SmsSystemEnum;
use Illuminate\Support\Facades\Http;

class SmsRu implements SmsSystemContract
{
    public function getBaseUrl(): string
    {
        return "https://sms.ru/sms/send";
    }

    public function send(SendSmsDto $dto): SmsDto
    {
//        $response = Http::post($this->getBaseUrl(), [
//            "api_id" => "7B68DF8A-0973-F6F0-CE86-0F7283F5624D",
//            "to" => $dto->phone,
//            "msg" => $dto->message,
//            "json" => 1,
//        ]);

        $response = Http::get("https://sms.ru/sms/send?api_id={$this->getToken()}&to=$dto->phone&msg=$dto->message&json=1");

        $json = $response->json();

        return new SmsDto(
            phone: $dto->phone,
            message: $dto->message,
            smsSystem: $this->getSystemEnum(),
            code: $json['sms'][$dto->phone]['status_code'] ??  $json['status_code'],
            userId: null,
            responseMessage: $json['sms'][$dto->phone]['status_text'] ?? $json['status_text'],
        );
    }

    public function getSystemEnum(): SmsSystemEnum
    {
        return SmsSystemEnum::SMS_RU;
    }

    private function getToken(): string
    {
        return '7B68DF8A-0973-F6F0-CE86-0F7283F5624D';
    }
}
