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
    case CITY_DISTANCE = 'city_distance';
    case RENT = 'rent';
    case LAYOUT = 'layout';
    case FURNISH = 'furnish';
    case SQUARE_KITCHEN = 'square_kitchen';
    case LOGGIA = 'loggia';
    case LOGGIA_AREA = 'loggia_area';
    case WINDOW_VIEW = 'window_view';
    case ROAD = 'road';
    case HEATING = 'heating';
    case BUILDING_TYPE = 'building_type';
    case BUILT_YEAR = 'built_year';
    case ELEVATOR = 'elevator';
    case FLOORS = 'floors';
    case GAZ = 'gaz';
    case WATER = 'water';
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
    case SAWERAGE = 'sewerage';
    case WALL_MATERIAL = 'wall_material';


    public function getLabel(): string
    {
        return match ($this) {
          self::PRICE => 'Стоимость',
          self::ROOMS => 'Комнатность',
          self::SECTION => 'Секция',
          self::FLAT_NUMBER => 'Номер квартиры',
          self::SQUARE => 'Общая площадь',
          self::FLOOR_FLAT => 'Этаж',
          self::CITY_DISTANCE => 'До города',
          self::RENT => 'Период аренды',
          self::LAYOUT => 'Тип планировки',
          self::FURNISH => 'Тип отделки',
          self::SQUARE_KITCHEN => 'Площадь кухни',
          self::LOGGIA => 'Балкон',
          self::LOGGIA_AREA => 'Площадь балкона',
          self::WINDOW_VIEW => 'Вид из окон',
          self::ROAD => 'Дорога',
          self::HEATING => 'Тип отопления',
          self::BUILDING_TYPE => 'Тип постройки',
          self::BUILT_YEAR => 'Год постройки',
          self::ELEVATOR => 'Лифт',
          self::FLOORS => 'Этажность',
          self::GAZ => 'Газ',
          self::WATER => 'Тип водоснабжения',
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
          self::SAWERAGE => 'Тип канализации',
          self::WALL_MATERIAL => 'Материал стен',
        };
    }
}
