<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
use App\Modules\Tool\Models\Tag\ObjectTag;
use App\Modules\Tool\Models\Tag\Tag;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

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

        $kvartiua1 = ObjectModel::query()
            ->create([
                'title' => 'Вторичное жилье 1 однокомнатная',
                'description' => 'Описание вторичного жилья 1 однокомнатная',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/kvartiry-odnakomnatnye.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'secondary-1-odnokomnatnaya',
                'h1' => 'Вторичное жилье 1',
                'name' => 'ЖК 1',
                'min_area' => 50,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес 1',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 17000.0,
                'latitude' => 53.745802,
                'longitude' => 91.436944,
            ]);

        $kvartiua2 = ObjectModel::query()
            ->create([
                'title' => 'Вторичное жилье 2 двухкомнатная',
                'description' => 'Описание вторичного жилья 2 двухкомнатная',
                'price' => 1200000,
                'price_discount' => 1150000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/kvartiry-dvyxcomnatnya.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'secondary-2-dvyxkomnatnaya',
                'h1' => 'Вторичное жилье 2',
                'name' => 'ЖК 2',
                'min_area' => 75,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес 2',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 16000.0,
                'latitude' => 53.745802,
                'longitude' => 91.436944,
            ]);

        $kvartiuaRecent = ObjectModel::query()
            ->create([
                'title' => 'Вторичное жилье 2 двухкомнатная (аренда)',
                'description' => 'Описание вторичного жилья 2 двухкомнатная для аренды',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/kvartiry-dvyxcomnatnya.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'secondary-2-dvyxkomnatnaya-rent',
                'h1' => 'Вторичное жилье 2 (аренда)',
                'name' => 'ЖК 2 (аренда)',
                'min_area' => 75,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес 2 (аренда)',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 16000.0,
                'latitude' => 53.715301,
                'longitude' => 91.42134,
            ]);

        $room = ObjectModel::query()
            ->create([
                'title' => 'Комната 1',
                'description' => 'Описание комнаты 1',
                'price' => 500000,
                'price_discount' => 450000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/room.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'room-1',
                'h1' => 'Комната 1',
                'name' => 'Комната 1',
                'min_area' => 20,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес комнаты 1',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 22500.0,
                'latitude' => 53.726367,
                'longitude' => 91.420091,
            ]);

        $roomRent = ObjectModel::query()
            ->create([
                'title' => 'Комната 1 (аренда)',
                'description' => 'Описание комнаты 1 для аренды',
                'price' => 500000,
                'price_discount' => 450000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/room.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'room-1-rent',
                'h1' => 'Комната 1 (аренда)',
                'name' => 'Комната 1 (аренда)',
                'min_area' => 20,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес комнаты 1 (аренда)',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 22500.0,
                'latitude' => 53.728775,
                'longitude' => 91.425274,
            ]);

        $apartament = ObjectModel::query()
            ->create([
                'title' => 'Аппартаменты 1',
                'description' => 'Описание аппартаментов 1',
                'price' => 1500000,
                'price_discount' => 1450000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/apartment.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'apartment-1',
                'h1' => 'Аппартаменты 1',
                'name' => 'ЖК Апартаменты 1',
                'min_area' => 85,
                'on_home_page' => true,
                'short_term_rent' => false,
                'address' => 'Адрес Апартаменты 1',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 17500.0,
                'latitude' => 53.726367,
                'longitude' => 91.420091,
            ]);

        $smallHouse = ObjectModel::query()
            ->create([
                'title' => 'Малосемейки 1',
                'description' => 'Описание малосемеек 1',
                'price' => 600000,
                'price_discount' => 580000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/small-house.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'small-house-1',
                'h1' => 'Малосемейки 1',
                'name' => 'Малосемейки ЖК 1',
                'min_area' => 40,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес Малосемейки 1',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 15000.0,
                'latitude' => 53.696353,
                'longitude' => 91.410255,
            ]);

        $smallHouseRent = ObjectModel::query()
            ->create([
                'title' => 'Малосемейки 1',
                'description' => 'Описание малосемеек 1',
                'price' => 600000,
                'price_discount' => 580000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/small-house.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'small-house-1',
                'h1' => 'Малосемейки 1',
                'name' => 'Малосемейки ЖК 1',
                'min_area' => 40,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес Малосемейки 1',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 15000.0,
                'latitude' => 53.714155,
                'longitude' => 91.406365,
            ]);

        $dormitory = ObjectModel::query()
            ->create([
                'title' => 'Общежитие 1',
                'description' => 'Описание общежития 1',
                'price' => 450000,
                'price_discount' => 400000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/dormitory.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'dormitory-1',
                'h1' => 'Общежитие 1',
                'name' => 'Общежитие ЖК 1',
                'min_area' => 30,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес Общежитие 1',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 15000.0,
                'latitude' => 53.819939,
                'longitude' => 91.294291,
            ]);

        $penthouses = ObjectModel::query()
            ->create([
                'title' => 'Пентхаусы 1',
                'description' => 'Описание пентхауса 1',
                'price' => 3000000,
                'price_discount' => 2800000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/penthouses.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'penthouses-1',
                'h1' => 'Пентхаусы 1',
                'name' => 'ЖК Пентхаусы 1',
                'min_area' => 120,
                'on_home_page' => true,
                'short_term_rent' => false,
                'address' => 'Адрес Пентхаусы 1',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 25000.0,
                'latitude' => 53.716388,
                'longitude' => 91.415905,
            ]);

        ObjectModel::query()
            ->create([
                'title' => 'Пентхаусы 2',
                'description' => 'Описание пентхауса 2',
                'price' => 3000000,
                'price_discount' => 2800000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/penthouses.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'penthouses-2',
                'h1' => 'Пентхаусы 2',
                'name' => 'ЖК Пентхаусы 2',
                'min_area' => 120,
                'on_home_page' => true,
                'short_term_rent' => false,
                'address' => 'Адрес Пентхаусы 1',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 25000.0,
                'latitude' => 53.716388,
                'longitude' => 91.415905,
            ]);


        ObjectModel::query()
            ->create([
                'title' => 'Пентхаусы 3',
                'description' => 'Описание пентхауса 3',
                'price' => 3000000,
                'price_discount' => 2800000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/penthouses.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'penthouses-3',
                'h1' => 'Пентхаусы 3',
                'name' => 'ЖК Пентхаусы 3',
                'min_area' => 120,
                'on_home_page' => true,
                'short_term_rent' => false,
                'address' => 'Адрес Пентхаусы 3',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 25000.0,
                'latitude' => 53.716388,
                'longitude' => 91.415905,
            ]);

        $penthousesRent = ObjectModel::query()
            ->create([
                'title' => 'Пентхаусы 1',
                'description' => 'Описание пентхауса 1',
                'price' => 3000000,
                'price_discount' => 2800000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => '/images/penthouses.png',
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'penthouses-1',
                'h1' => 'Пентхаусы 1',
                'name' => 'ЖК Пентхаусы 1',
                'min_area' => 120,
                'on_home_page' => true,
                'short_term_rent' => false,
                'address' => 'Адрес Пентхаусы 1',
                'seo_description' => 'Полное описание объекта.',
                'price_per_metre' => 25000.0,
                'latitude' => 53.742602,
                'longitude' => 91.458,
            ]);


        foreach ($categories as $categoryData) {
            Category::query()->updateOrCreate($categoryData);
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
                    /** @phpstan-ignore-next-line */
                    'category_id' => $kvartiuaCatery->id,
                ],
                [
                    'object_id' => $kvartiua2->id,
                    /** @phpstan-ignore-next-line */
                    'category_id' => $kvartiuaCatery->id,
                ],
                [
                    'object_id' => $kvartiuaRecent->id,
                    /** @phpstan-ignore-next-line */
                    'category_id' => $kvartiuaCatery->id,
                ],
                [
                    'object_id' => $room->id,
                    /** @phpstan-ignore-next-line */
                    'category_id' => $roomCategory->id,
                ],
                [
                    'object_id' => $apartament->id,
                    /** @phpstan-ignore-next-line */
                    'category_id' => $apartamentCategory->id,
                ],
                [
                    'object_id' => $smallHouse->id,
                    /** @phpstan-ignore-next-line */
                    'category_id' => $smallHouseCategory->id,
                ],
                [
                    'object_id' => $dormitory->id,
                    /** @phpstan-ignore-next-line */
                    'category_id' => $dormitoryCategory->id,
                ],
                [
                    'object_id' => $penthouses->id,
                    /** @phpstan-ignore-next-line */
                    'category_id' => $penthousesCategory->id,
                ],

                [
                    'object_id' => $roomRent->id,
                    /** @phpstan-ignore-next-line */
                    'category_id' => $roomCategory->id,
                ],
                [
                    'object_id' => $penthousesRent->id,
                    /** @phpstan-ignore-next-line */
                    'category_id' => $penthousesCategory->id
                ],
                [
                    'object_id' => $smallHouseRent->id,
                    /** @phpstan-ignore-next-line */
                    'category_id' => $smallHouseCategory->id
                ]
            ]);

        $ids = [$kvartiua1->id, $kvartiua2->id,
            $room->id, $apartament->id,
            $smallHouse->id, $dormitory->id, $penthouses->id, $roomRent->id, $penthousesRent->id, $smallHouseRent->id];


        foreach ($ids as $id) {
            ObjectGallery::query()
                ->insert([
                    [
                        'object_id' => $id,
                        'image_path' => '/images/penthouses.png'
                    ],
                    [
                        'object_id' => $id,
                        'image_path' => '/images/small-house.png'
                    ],
                    [
                        'object_id' => $id,
                        'image_path' => '/images/dormitory.png'
                    ],
                    [
                        'object_id' => $id,
                        'image_path' => '/images/penthouses.png'
                    ],
                    [
                        'object_id' => $id,
                        'image_path' => '/images/room.png'
                    ]
                ]);
        }


        $objects = ObjectModel::query()->get();

        $tagsId = [];
        for ($i = 1; $i < 10; $i++) {
            $title = Str::random(5);

            $tagsId[] = Tag::query()->create(['name' => $title])->id;
        }


        foreach ($objects as $object) {
            ObjectTag::query()
                ->create([
                    'tag_id' => $tagsId[array_rand($tagsId)],
                    'instance_id' => $object->id,
                    'instance_type' => $object->getMorphClass()
                ]);
        }
    }
}
