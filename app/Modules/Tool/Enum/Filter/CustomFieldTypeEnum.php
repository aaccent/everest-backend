<?php

namespace App\Modules\Tool\Enum\Filter;

use App\Modules\System\Helpers\EnumTrait;

enum CustomFieldTypeEnum: string
{
    use EnumTrait;
    case TEXT = 'text';
    case LIST = 'list';
    case MULTILIST = 'multilist';
    case TOGGLE = 'toggle';
    case RANGE = 'range';
    case INLINE_MULTILIST = 'inline-multilist';

    public function getLabel(): string
    {
        return match ($this) {
            self::TEXT => 'Текст',
            self::LIST => 'Список',
            self::MULTILIST => 'Мультисписок',
            self::TOGGLE => 'Переключатель',
            self::RANGE => 'range',
            self::INLINE_MULTILIST => 'inline-multilist',
        };
    }
}
