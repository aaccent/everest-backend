<?php

namespace App\Modules\Catalog\Enums;

enum ObjectDealTypeEnum: string
{
    case SALE = 'sale';
    case RENT = 'rent';

    case RENT_ONE_DAY = 'rent_one_day';
}
