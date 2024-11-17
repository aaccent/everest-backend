<?php

namespace App\Modules\Catalog\Enums;

use Exception;

enum ObjectTypeEnum: int
{
    case NEW_BUILDING = 1;
    case SECONDARY = 2;
    case HOUSE = 3;
    case PLOT = 4;
    case COMMERCIAL = 5;
    case RENT = 6;
    case GARAGE = 7;

    public function getStringValue(): string
    {
        return match ($this) {
            self::NEW_BUILDING => 'new-building',
            self::SECONDARY => 'secondary-housing',
            self::HOUSE => 'house',
            self::PLOT => 'plot',
            self::COMMERCIAL => 'commercial',
            self::RENT => 'rent',
            self::GARAGE => 'garage',
        };
    }

    public static function getEnumByStringValue(string $value): self
    {
        return match ($value) {
            self::NEW_BUILDING->getStringValue() => self::NEW_BUILDING,
            self::SECONDARY->getStringValue() => self::SECONDARY,
            self::HOUSE->getStringValue() => self::HOUSE,
            self::PLOT->getStringValue() => self::PLOT,
            self::COMMERCIAL->getStringValue() => self::COMMERCIAL,
            self::RENT->getStringValue() => self::RENT,
            self::GARAGE->getStringValue() => self::GARAGE,
            default => throw new Exception('Unexpected match value'),
        };
    }
}
