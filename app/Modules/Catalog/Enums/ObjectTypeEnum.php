<?php

namespace App\Modules\Catalog\Enums;

use Exception;

enum ObjectTypeEnum: int
{
    case NEW_BUILDING = 1;
    case SECONDARY = 2;

    public function getStringValue(): string
    {
        return match ($this) {
            self::NEW_BUILDING => 'new-building',
            self::SECONDARY => 'secondary-housing',
        };
    }

    public static function getEnumByStringValue(string $value): self
    {
        return match ($value) {
            self::NEW_BUILDING->getStringValue() => self::NEW_BUILDING,
            self::SECONDARY->getStringValue() => self::SECONDARY,
            default => throw new Exception('Unexpected match value'),
        };
    }
}
