<?php

namespace App\Modules\Tool\Enum\Filter;

use App\Modules\System\Helpers\EnumTrait;
use Filament\Support\Contracts\HasLabel;

enum CategoryFieldTypeEnum: string implements HasLabel
{
    use EnumTrait;
    case MAIN = 'main';
    case FLAT = 'flat';
    case PLOT = 'plot';
    case HOUSE = 'house';
    case COMMUNICATION = 'communications';
    case YARD = 'Yard';
    case GARAGE = 'garage';

    public function getLabel(): string
    {
        return match ($this) {
            self::MAIN => 'Основные',
            self::FLAT => 'Квартиры',
            self::PLOT => 'Участок',
            self::HOUSE => 'Дом',
            self::COMMUNICATION => 'Коммуникации',
            self::YARD => 'Двор',
            self::GARAGE => 'Гараж',
        };
    }
}
