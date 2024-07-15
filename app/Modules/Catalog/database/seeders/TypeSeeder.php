<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Type\Type;
use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    public function run(): void
    {
        $newBuildingType = Type::create([
            'id' => ObjectTypeEnum::NEW_BUILDING->value,
            'name' => 'Новостройки',
            'seo_title' => 'Новостройки',
            'seo_url' => ObjectTypeEnum::NEW_BUILDING->getStringValue()
        ]);

        $secondaryType = Type::create([
            'id' => ObjectTypeEnum::SECONDARY->value,
            'name' => 'Вторичная недвижимость',
            'seo_title' => 'Вторичная недвижимость',
            'seo_url' => ObjectTypeEnum::SECONDARY->getStringValue(),
        ]);
    }
}
