<?php

namespace App\Modules\Tool\Enum\Filter;

use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\System\Helpers\EnumTrait;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Database\Eloquent\Builder;

enum CustomFieldInstanceEnum: string implements HasLabel
{
    use EnumTrait;
    case OBJECT = 'object';
    case COMPLEX = 'complex';

    public function getLabel(): string
    {
        return match ($this) {
          self::OBJECT => 'Объекты',
          self::COMPLEX => 'Новостройки',
        };
    }

    public function getModel(): Builder|ObjectModel|NewBuilding
    {
        return match ($this) {
            self::OBJECT => ObjectModel::query(),
            self::COMPLEX => NewBuilding::query(),
        };
    }
}
