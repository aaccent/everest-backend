<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Квартиры',
                'seo_title' => 'Квартиры',
                'seo_url' => 'kvartiua',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
                'icon_url' => '/images/Rectangle 1909.png',
            ],
            [
                'name' => 'Комнаты',
                'seo_title' => 'Комнаты',
                'seo_url' => 'room',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
                'icon_url' => '/images/Rectangle 1909 (1).png',
            ],
            [
                'name' => 'Аппартаменты',
                'seo_title' => 'Аппартаменты',
                'seo_url' => 'apartment',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
                'icon_url' => '/images/Rectangle 1909 (6).png',
            ],
            [
                'name' => 'Малосемейки',
                'seo_title' => 'Малосемейки',
                'seo_url' => 'small-house',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
                'icon_url' => '/images/Rectangle 1909.png',
            ],
            [
                'name' => 'Общежитие',
                'seo_title' => 'Общежитие',
                'seo_url' => 'dormitory',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
                'icon_url' => '/images/Rectangle 1909 (10).png',
            ],
            [
                'name' => 'Пентхаусы',
                'seo_title' => 'Пентхаусы',
                'seo_url' => 'penthouses',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
                'icon_url' => '/images/Rectangle 1909 (8).png',
            ],
            [
                'name' => 'Дом',
                'seo_title' => 'Дом',
                'seo_url' => 'house',
                'type_id' => ObjectTypeEnum::HOUSE->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 1,
            ],
            [
                'name' => 'Дача',
                'seo_title' => 'Дача',
                'seo_url' => 'country-house',
                'type_id' => ObjectTypeEnum::HOUSE->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 3,
            ],
            [
                'name' => 'Дуплекс',
                'seo_title' => 'Дуплекс',
                'seo_url' => 'duplex',
                'type_id' => ObjectTypeEnum::HOUSE->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 5,
            ],
            [
                'name' => 'Коттедж',
                'seo_title' => 'Коттедж',
                'seo_url' => 'cottage',
                'type_id' => ObjectTypeEnum::HOUSE->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 4,
            ],
            [
                'name' => 'Таунхаус',
                'seo_title' => 'Таунхаус',
                'seo_url' => 'town-house',
                'type_id' => ObjectTypeEnum::HOUSE->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 2,
            ],
            [
                'name' => 'Под коммерцию',
                'seo_title' => 'Под коммерцию',
                'seo_url' => 'commercial-plot',
                'type_id' => ObjectTypeEnum::PLOT->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 2,
            ],
            [
                'name' => 'Под частную застройку',
                'seo_title' => 'Под частную застройку',
                'seo_url' => 'development',
                'type_id' => ObjectTypeEnum::PLOT->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 1,
            ],
            [
                'name' => 'Бокс в гаражном кооперативе',
                'seo_title' => 'Бокс в гаражном кооперативе',
                'seo_url' => 'cooperative',
                'type_id' => ObjectTypeEnum::GARAGE->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 1,
            ],
            [
                'name' => 'Отдельно стоящий гараж',
                'seo_title' => 'Отдельно стоящий гараж',
                'seo_url' => 'detached',
                'type_id' => ObjectTypeEnum::GARAGE->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 4,
            ],
            [
                'name' => 'Внутри жилого комплекса',
                'seo_title' => 'Внутри жилого комплекса',
                'seo_url' => 'inside-complex',
                'type_id' => ObjectTypeEnum::GARAGE->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 2,
            ],
            [
                'name' => 'Крытая стоянка',
                'seo_title' => 'Крытая стоянка',
                'seo_url' => 'covered-parking',
                'type_id' => ObjectTypeEnum::GARAGE->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 3,
            ],
            [
                'name' => 'Отдельно стоящий паркинг',
                'seo_title' => 'Отдельно стоящий паркинг',
                'seo_url' => 'detached-parking',
                'type_id' => ObjectTypeEnum::GARAGE->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 5,
            ],
            [
                'name' => 'Открытая стоянка',
                'seo_title' => 'Открытая стоянка',
                'seo_url' => 'open-parking',
                'type_id' => ObjectTypeEnum::GARAGE->value,
                'icon_url' => '/images/Rectangle 1909.png',
                'external_category_id' => 6,
            ],


        ];

        foreach ($categories as $categoryData) {
            Category::query()->updateOrCreate($categoryData);
        }

        Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'kvartiua')
            ->first();

        Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'kvartiry-odnakomnatnye')
            ->first();

        Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'kvartiry-dvyxcomnatnya')
            ->first();

        Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'room')
            ->first();

         Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'apartment')
            ->first();


        Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'small-house')
            ->first();

        Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'dormitory')
            ->first();

        Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'penthouses')
            ->first();
    }
}
