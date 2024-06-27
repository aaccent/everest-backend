<?php

namespace App\Modules\Tool\Enum;

enum BankEnum: string
{
    case SBER = 'sber';
    case SOVKOMBANK = 'sovkombank';
    case ALFA_BANK = 'alfa-bank';
    case VTB = 'vtb';

    public function getLabel(): string
    {
        return match ($this) {
            self::SBER => 'Сбербанк',
            self::SOVKOMBANK => 'Совкомбанк',
            self::ALFA_BANK => 'Алфа-банк',
            self::VTB => 'ВТБ',
        };
    }
}
