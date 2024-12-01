<?php

namespace App\Console\Commands;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Filter\Models\CustomFieldTypeObject\CustomFieldTypeObject;
use App\Modules\Tool\Enum\Filter\CustomFieldSlugEnum;
use Illuminate\Console\Command;

class ChangeMainFilterCommand extends Command
{
    protected $signature = 'change:main-filter';

    protected $description = 'Command description';

    public function handle(): void
    {
        CustomFieldTypeObject::query()
            ->where('type_id', ObjectTypeEnum::GARAGE->value)
            ->whereHas('customField', function ($query) {
                $query->whereIn('slug', [CustomFieldSlugEnum::PRICE, CustomFieldSlugEnum::SQUARE_GARAGE]);
            })->update([
                'is_main' => true
            ]);

        CustomFieldTypeObject::query()
            ->where('type_id', ObjectTypeEnum::NEW_BUILDING->value)
            ->whereHas('customField', function ($query) {
                $query->whereIn('slug', [CustomFieldSlugEnum::PRICE, CustomFieldSlugEnum::ROOMS, CustomFieldSlugEnum::SQUARE, CustomFieldSlugEnum::FLOORS]);
            })->update([
                'is_main' => true
            ]);

        CustomFieldTypeObject::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->whereHas('customField', function ($query) {
                $query->whereIn('slug', [CustomFieldSlugEnum::PRICE, CustomFieldSlugEnum::ROOMS, CustomFieldSlugEnum::SQUARE, CustomFieldSlugEnum::FLOORS]);
            })->update([
                'is_main' => true
            ]);

        CustomFieldTypeObject::query()
            ->where('type_id', ObjectTypeEnum::HOUSE->value)
            ->whereHas('customField', function ($query) {
                $query->whereIn('slug', [CustomFieldSlugEnum::PRICE, CustomFieldSlugEnum::ROOMS, CustomFieldSlugEnum::SQUARE, CustomFieldSlugEnum::FLOORS]);
            })->update([
                'is_main' => true
            ]);

        CustomFieldTypeObject::query()
            ->where('type_id', ObjectTypeEnum::PLOT->value)
            ->whereHas('customField', function ($query) {
                $query->whereIn('slug', [CustomFieldSlugEnum::PRICE, CustomFieldSlugEnum::SQUARE_PLOT, CustomFieldSlugEnum::CITY_DISTANCE]);
            })->update([
                'is_main' => true
            ]);
    }
}
