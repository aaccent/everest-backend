<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Database\Seeder;

class SecondarySeeder extends Seeder
{
    public function run(): void
    {
        ObjectModel::query()
            ->create([
                'title' => 'Вторичное жилье 1',
                'description' => 'Описаание вторичного жилья 1',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value
            ]);
    }

}
