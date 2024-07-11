<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
use Illuminate\Database\Seeder;

class SecondarySeeder extends Seeder
{
    public function run(): void
    {

        $categories = [
            [
                'name' => 'Квартиры',
                'seo_title' => 'Квартиры',
                'seo_url' => 'kvartiua',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
                'children' => [
                    [
                        'name' => 'Квартира 1 комнатная',
                        'seo_title' => 'Квартира 1 комнатная',
                        'seo_url' => 'kvartiry-odnakomnatnye',
                        'type_id' => ObjectTypeEnum::SECONDARY->value,
                    ],
                    [
                        'name' => 'Квартира 2 комнатная',
                        'seo_title' => 'Квартира 2 комнатная',
                        'seo_url' => 'kvartiry-dvyxcomnatnya',
                        'type_id' => ObjectTypeEnum::SECONDARY->value,
                    ],
                ],
            ],
            [
                'name' => 'Комнаты',
                'seo_title' => 'Комнаты',
                'seo_url' => 'room',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
            ],
            [
                'name' => 'Аппартаменты',
                'seo_title' => 'Аппартаменты',
                'seo_url' => 'apartment',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
            ],
            [
                'name' => 'Малосемейки',
                'seo_title' => 'Малосемейки',
                'seo_url' => 'small-house',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
            ],
            [
                'name' => 'Общежитие',
                'seo_title' => 'Общежитие',
                'seo_url' => 'dormitory',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
            ],
            [
                'name' => 'Пентхаусы',
                'seo_title' => 'Пентхаусы',
                'seo_url' => 'penthouses',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
            ]

        ];

        $kvartiua1 = ObjectModel::query()
            ->create([
                'title' => 'Вторичное жилье 1 однокомнатная',
                'description' => 'Описаание вторичного жилья 1 однокомнатная',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/kvartiry-odnakomnatnye.png'
            ]);

        $kvartiua2 = ObjectModel::query()
            ->create([
                'title' => 'Вторичное жилье 2 двухуомнатная',
                'description' => 'Описаание вторичного жилья 2 двухуомнатная',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/kvartiry-dvyxcomnatnya.png'
            ]);

        $room = ObjectModel::query()
            ->create([
                'title' => 'Комната 1',
                'description' => 'Комната 1',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/room.png'
            ]);

        $apartament = ObjectModel::query()
            ->create([
                'title' => 'Аппартаменты 1',
                'description' => 'Аппартаменты 1',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/apartment.png'
            ]);

        $smallHouse = ObjectModel::query()
            ->create([
                'title' => 'Малосемейки 1',
                'description' => 'Малосемейки 1',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/small-house.png'
            ]);

        $dormitory = ObjectModel::query()
            ->create([
                'title' => 'Общежитие 1',
                'description' => 'Общежитие 1',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/dormitory.png'
            ]);

        $penthouses = ObjectModel::query()
            ->create([
                'title' => 'Пентхаусы 1',
                'description' => 'Пентхаусы 1',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/penthouses.png'
            ]);

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        $kvartiuaCatery = Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'kvartiua')
            ->first();

        $kvartiryOdnakomnatnye = Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'kvartiry-odnakomnatnye')
            ->first();

        $kvartiryDvyxcomnatnya = Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'kvartiry-dvyxcomnatnya')
            ->first();

        $roomCategory = Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'room')
            ->first();

        $apartamentCategory = Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'apartment')
            ->first();


        $smallHouseCategory = Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'small-house')
            ->first();

        $dormitoryCategory = Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'dormitory')
            ->first();

        $penthousesCategory = Category::query()
            ->where('type_id', ObjectTypeEnum::SECONDARY->value)
            ->where('seo_url', 'penthouses')
            ->first();


        ObjectCategory::query()
            ->insert([
                [
                    'object_id' => $kvartiua1->id,
                    'category_id' => $kvartiuaCatery->id,
                ],
                [
                    'object_id' => $kvartiua2->id,
                    'category_id' => $kvartiuaCatery->id,
                ],
                [
                    'object_id' => $kvartiua1->id,
                    'category_id' => $kvartiryOdnakomnatnye->id,
                ],
                [
                    'object_id' => $kvartiua2->id,
                    'category_id' => $kvartiryDvyxcomnatnya->id,
                ],
                [
                    'object_id' => $room->id,
                    'category_id' => $roomCategory->id,
                ],
                [
                    'object_id' => $apartament->id,
                    'category_id' => $apartamentCategory->id,
                ],
                [
                    'object_id' => $smallHouse->id,
                    'category_id' => $smallHouseCategory->id,
                ],
                [
                    'object_id' => $dormitory->id,
                    'category_id' => $dormitoryCategory->id,
                ],
                [
                    'object_id' => $penthouses->id,
                    'category_id' => $penthousesCategory->id,
                ]
            ]);


    }
}
