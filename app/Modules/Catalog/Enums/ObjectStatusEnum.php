<?php

namespace App\Modules\Catalog\Enums;
use Filament\Support\Contracts\HasLabel;
use Exception;

enum ObjectStatusEnum: string implements HasLabel
{
    case MODERATION = 'moderation';
    case SHOW = 'show';
    case HIDDEN = 'hidden';

    public function getLabel(): ?string
    {
       return match ($this) {
            self::MODERATION => 'На модерации',
            self::SHOW => 'Показывать',
            self::HIDDEN => 'Скрыт',
        };
    }
}
