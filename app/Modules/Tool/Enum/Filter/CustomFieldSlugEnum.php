<?php

namespace App\Modules\Tool\Enum\Filter;

use App\Modules\Catalog\Models\Complex\Complex;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\System\Helpers\EnumTrait;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Database\Eloquent\Builder;

enum CustomFieldSlugEnum: string implements HasLabel
{
    use EnumTrait;
    case PRICE = 'price';
    case ROOMS = 'rooms';
    case SECTION = 'section';
    case FLAT_NUMBER = 'flat_number';
    case SQUARE = 'square';
    case FLOOR_FLAT = 'floor_flat';
    case FLOOR = 'floor';
    case CITY_DISTANCE = 'city_distance';
    case RENT = 'rent';
    case LAYOUT = 'layout';
    case FURNISH = 'furnish';
    case FURNISH_HOUSE = 'furnish_house';
    case SQUARE_KITCHEN = 'square_kitchen';
    case LOGGIA = 'loggia';
    case LOGGIA_AREA = 'loggia_area';
    case WINDOW_VIEW = 'window_view';
    case ROAD = 'road';
    case ROAD_YARD = 'roadyard';
    case HEATING = 'heating';
    case HEATING_PLOT = 'heating_plot';
    case BUILDING_TYPE = 'building_type';
    case BUILT_YEAR = 'built_year';
    case ELEVATOR = 'elevator';
    case FLOORS = 'floors';
    case GAZ = 'gaz';
    case WATER = 'water';
    case WATER_PLOT = 'water_plot';
    case PARKING = 'parking';
    case AREA_LIVING = 'area_living';
    case AREA_HALLWAY = 'area_hallway';
    case ROOF_HEIGHT = 'roof_height';
    case BATHROOM = 'bathroom';
    case CADASTRIAL_NUM = 'cadastral_num';
    case CADASTRIAL_NUM_LAND = 'cadastral_num_land';
    case CORPUS = 'corpus';
    case GARBAGE_CHUTE = 'garbage_chute';
    case AREA_ROOM = 'area_room';
    case HAS_ELECTRICITY = 'has_electricity';
    case ELECTRICITY = 'electricity';
    case ELECTRICITY_KW = 'electricity_kw';
    case AREA_LAND = 'area_land';
    case POOL = 'pool';
    case SAUNA = 'sauna';
    case HOUSE_SERIAL = 'house_serial';
    case SEWERAGE = 'sewerage';
    case SEWERAGE_PLOT = 'sewerage_plot';
    case FLOORS_GARAGE = 'floors_garage';
    case FLOOR_FLAT_GARAGE = 'floor_flat_garage';
    case FLOOR_GARAGE = 'floor_garage';
    case SQUARE_GARAGE = 'square_garage';
    case HEATING_GARAGE = 'heating_garage';
    case FLAT_NUMBER_GARAGE = 'flat_number_garage';
    case HAS_ELECTRICITY_GARAGE = 'has_electricity_garage';

    case WALL_MATERIAL = 'wall_material';
    case GARBAGE_CHUTE_GARAGE = 'garbage_chute_garage';
    case SQUARE_PLOT = 'square_plot';
    case ENTRANCE_TYPE = 'entrance_type';
    case REALTY_CLASS = 'realty_class';

    public function getLabel(): string
    {
        return match ($this) {
            self::PRICE => 'Стоимость',
            self::ROOMS => 'Комнатность',
            self::SECTION => 'Секция',
            self::FLAT_NUMBER => 'Номер квартиры',
            self::SQUARE => 'Общая площадь',
            self::FLOOR_FLAT => 'Этажей в квартире',
            self::FLOOR => 'Этаж',
            self::CITY_DISTANCE => 'До города',
            self::RENT => 'Период аренды',
            self::LAYOUT => 'Тип планировки',
            self::FURNISH => 'Тип отделки',
            self::FURNISH_HOUSE => 'Тип отделки',
            self::SQUARE_KITCHEN => 'Площадь кухни',
            self::LOGGIA => 'Балкон',
            self::LOGGIA_AREA => 'Площадь балкона',
            self::WINDOW_VIEW => 'Вид из окон',
            self::ROAD => 'Дорога',
            self::ROAD_YARD => 'Дорога',
            self::HEATING => 'Тип отопления',
            self::HEATING_PLOT => 'Тип отопления',
            self::BUILDING_TYPE => 'Тип постройки',
            self::BUILT_YEAR => 'Год постройки',
            self::ELEVATOR => 'Лифт',
            self::FLOORS => 'Этажность',
            self::GAZ => 'Газ',
            self::WATER => 'Тип водоснабжения',
            self::WATER_PLOT => 'Тип водоснабжения',
            self::PARKING => 'Парковка',
            self::AREA_LIVING => 'Жилая площадь',
            self::AREA_HALLWAY => 'Площадь прихожей',
            self::ROOF_HEIGHT => 'Высота потолка',
            self::BATHROOM => 'Санузел',
            self::CADASTRIAL_NUM => 'Кадастровый номер',
            self::CADASTRIAL_NUM_LAND => 'Кадастровый номер участка',
            self::CORPUS => 'Корпус',
            self::GARBAGE_CHUTE => 'Мусоропровод',
            self::AREA_ROOM => 'Площадь комнаты',
            self::HAS_ELECTRICITY => 'Наличие электричества',
            self::ELECTRICITY => 'Электричество',
            self::ELECTRICITY_KW => 'Мощность электричества',
            self::AREA_LAND => 'Площадь земельного участка',
            self::POOL => 'Бассейн',
            self::SAUNA => 'Сауна',
            self::HOUSE_SERIAL => 'Серийный номер дома',
            self::SEWERAGE => 'Тип канализации',
            self::SEWERAGE_PLOT => 'Тип канализации',
            self::FLOORS_GARAGE => 'Этажность',
            self::FLOOR_FLAT_GARAGE => 'Этажей в гараже',
            self::FLOOR_GARAGE => 'Этаж',
            self::SQUARE_GARAGE => 'Общая площадь',
            self::HEATING_GARAGE => 'Тип отопления',
            self::FLAT_NUMBER_GARAGE => 'Номер',
            self::HAS_ELECTRICITY_GARAGE => 'Наличие электричества',
            self::WALL_MATERIAL => 'Материал стен',
            self::GARBAGE_CHUTE_GARAGE => 'Мусоропровод',
            self::SQUARE_PLOT => 'Площадь участка, сот',
            self::ENTRANCE_TYPE => 'Вход',
            self::REALTY_CLASS => 'Вид здания',
        };
    }
}
