<?php

namespace App\Modules\Catalog\Enums;

enum ObjectSortEnum: string
{
    case FLAT_NUMBER = 'flat_number';
    case SECTION = 'section';
    case ROOM = 'room';
    case SQUARE = 'square';
    case FLOOR = 'floor';
    case FINISH_TYPE = 'finish_type';
    case PRICE = 'price';
}
