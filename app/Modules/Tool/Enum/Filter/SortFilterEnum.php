<?php

namespace App\Modules\Tool\Enum\Filter;

enum SortFilterEnum: string
{
    case DEFAULT = 'default';
    case POPULARITY = 'popularity';
    case DATE = 'date';
    case EXPENSIVE_FIRST = 'expensive_first';
    case CHEAP_FIRST = 'cheap_first';
    case PRICE_PER_M2_EXPENSIVE_FIRST = 'price_per_m2_expensive_first';
    case PRICE_PER_M2_CHEAP_FIRST = 'price_per_m2_cheap_first';

    public function getLabel(): string
    {
        return match($this) {
            self::DEFAULT => 'По умолчанию',
            self::POPULARITY => 'По популярности',
            self::DATE => 'По дате публикации',
            self::EXPENSIVE_FIRST => 'Сначала дорогие',
            self::CHEAP_FIRST => 'Сначала недорогие',
            self::PRICE_PER_M2_EXPENSIVE_FIRST => 'Цена за м², сначала дорогие',
            self::PRICE_PER_M2_CHEAP_FIRST => 'Цена за м², сначала недорогие',
        };
    }
}
