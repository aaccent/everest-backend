<?php

namespace App\Modules\Catalog\Enums;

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
}
