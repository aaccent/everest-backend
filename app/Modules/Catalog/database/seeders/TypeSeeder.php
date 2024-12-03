<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Type\Type;
use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    public function run(): void
    {
        Type::create([
            'id' => ObjectTypeEnum::NEW_BUILDING->value,
            'name' => 'Новостройки',
            'seo_title' => 'Новостройки',
            'seo_url' => ObjectTypeEnum::NEW_BUILDING->getStringValue(),
            'icon_url' => '/images/Vector.png'
        ]);

        Type::create([
            'id' => ObjectTypeEnum::SECONDARY->value,
            'name' => 'Вторичная недвижимость',
            'seo_title' => 'Вторичная недвижимость',
            'seo_url' => ObjectTypeEnum::SECONDARY->getStringValue(),
            'icon_url' => '/images/Vector.png'
        ]);

        Type::create([
            'id' => ObjectTypeEnum::HOUSE->value,
            'name' => 'Дома',
            'seo_title' => 'Дома',
            'seo_url' => ObjectTypeEnum::HOUSE->getStringValue(),
            'icon_url' => '/images/house.png'
        ]);

        Type::create([
            'id' => ObjectTypeEnum::PLOT->value,
            'name' => 'Участок',
            'seo_title' => 'Участок',
            'seo_url' => ObjectTypeEnum::PLOT->getStringValue(),
            'icon_url' => '/images/three.png'
        ]);

//        Type::create([
//            'id' => ObjectTypeEnum::COMMERCIAL->value,
//            'name' => 'Коммерция',
//            'seo_title' => 'Коммерция',
//            'seo_url' => ObjectTypeEnum::COMMERCIAL->getStringValue(),
//            'icon_url' => '/images/commerce.png'
//        ]);
//
//        Type::create([
//            'id' => ObjectTypeEnum::RENT->value,
//            'name' => 'Аренда',
//            'seo_title' => 'Аренда',
//            'seo_url' => ObjectTypeEnum::RENT->getStringValue(),
//            'icon_url' => '/images/rent.png'
//        ]);

        Type::create([
            'id' => ObjectTypeEnum::GARAGE->value,
            'name' => 'Гараж',
            'seo_title' => 'Гараж',
            'seo_url' => ObjectTypeEnum::GARAGE->getStringValue(),
            'icon_url' => '/images/garage.png'
        ]);
    }
}
