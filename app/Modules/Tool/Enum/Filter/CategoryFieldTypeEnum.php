<?php

namespace App\Modules\Tool\Enum\Filter;

enum CategoryFieldTypeEnum: string
{
    case MAIN = 'main';
    case FLAT = 'flat';
    case PLOT = 'plot';
    case HOUSE = 'house';
    case COMMUNICATION = 'communications';
    case YARD = 'Yard';

    public function getLabel(): string
    {
        return match ($this) {
            self::MAIN => 'Основные',
            self::FLAT => 'Квартиры',
            self::PLOT => 'Участок',
            self::HOUSE => 'Дом',
            self::COMMUNICATION => 'Коммуникации',
            self::YARD => 'Двор',
        };
    }
}
