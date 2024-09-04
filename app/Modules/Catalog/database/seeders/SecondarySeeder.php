<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
use Aws\S3\S3Client;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Filesystem\AwsS3V3Adapter;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\Filesystem;



class SecondarySeeder extends Seeder
{
    public function run(): void
    {

        $categories = [
            [
                'name' => 'Квартиры',
                'seo_title' => 'Квартиры',
                'seo_url' => 'kvartiua',
                'icon_url' => $this->getRandomImageFromS3(),
                'type_id' => ObjectTypeEnum::SECONDARY->value,
            ],
            [
                'name' => 'Комнаты',
                'seo_title' => 'Комнаты',
                'seo_url' => 'room',
                'icon_url' => $this->getRandomImageFromS3(),
                'type_id' => ObjectTypeEnum::SECONDARY->value,
            ],
            [
                'name' => 'Аппартаменты',
                'seo_title' => 'Аппартаменты',
                'seo_url' => 'apartment',
                'icon_url' => $this->getRandomImageFromS3(),
                'type_id' => ObjectTypeEnum::SECONDARY->value,
            ],
            [
                'name' => 'Малосемейки',
                'seo_title' => 'Малосемейки',
                'seo_url' => 'small-house',
                'icon_url' => $this->getRandomImageFromS3(),
                'type_id' => ObjectTypeEnum::SECONDARY->value,
            ],
            [
                'name' => 'Общежитие',
                'seo_title' => 'Общежитие',
                'seo_url' => 'dormitory',
                'icon_url' => $this->getRandomImageFromS3(),
                'type_id' => ObjectTypeEnum::SECONDARY->value,
            ],
            [
                'name' => 'Пентхаусы',
                'seo_title' => 'Пентхаусы',
                'seo_url' => 'penthouses',
                'icon_url' => $this->getRandomImageFromS3(),
                'type_id' => ObjectTypeEnum::SECONDARY->value,
            ]

        ];

        $kvartiua1 = ObjectModel::query()
            ->create([
                'title' => 'Вторичное жилье 1 однокомнатная',
                'description' => 'Описание вторичного жилья 1 однокомнатная',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'secondary-1-odnokomnatnaya',
                'h1' => 'Вторичное жилье 1',
                'name' => 'ЖК 1',
                'min_area' => 50,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес 1',
                'text' => 'Полное описание объекта.',
                'price_per_metre' => 17000.0,
            ]);

        $kvartiua2 = ObjectModel::query()
            ->create([
                'title' => 'Вторичное жилье 2 двухкомнатная',
                'description' => 'Описание вторичного жилья 2 двухкомнатная',
                'price' => 1200000,
                'price_discount' => 1150000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'secondary-2-dvyxkomnatnaya',
                'h1' => 'Вторичное жилье 2',
                'name' => 'ЖК 2',
                'min_area' => 75,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес 2',
                'text' => 'Полное описание объекта.',
                'price_per_metre' => 16000.0,
            ]);

        $kvartiuaRecent = ObjectModel::query()
            ->create([
                'title' => 'Вторичное жилье 2 двухкомнатная (аренда)',
                'description' => 'Описание вторичного жилья 2 двухкомнатная для аренды',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'secondary-2-dvyxkomnatnaya-rent',
                'h1' => 'Вторичное жилье 2 (аренда)',
                'name' => 'ЖК 2 (аренда)',
                'min_area' => 75,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес 2 (аренда)',
                'text' => 'Полное описание объекта.',
                'price_per_metre' => 16000.0,
            ]);

        $room = ObjectModel::query()
            ->create([
                'title' => 'Комната 1',
                'description' => 'Описание комнаты 1',
                'price' => 500000,
                'price_discount' => 450000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'room-1',
                'h1' => 'Комната 1',
                'name' => 'Комната 1',
                'min_area' => 20,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес комнаты 1',
                'text' => 'Полное описание объекта.',
                'price_per_metre' => 22500.0,
            ]);

        $roomRent = ObjectModel::query()
            ->create([
                'title' => 'Комната 1 (аренда)',
                'description' => 'Описание комнаты 1 для аренды',
                'price' => 500000,
                'price_discount' => 450000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'room-1-rent',
                'h1' => 'Комната 1 (аренда)',
                'name' => 'Комната 1 (аренда)',
                'min_area' => 20,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес комнаты 1 (аренда)',
                'text' => 'Полное описание объекта.',
                'price_per_metre' => 22500.0,
            ]);

        $apartament = ObjectModel::query()
            ->create([
                'title' => 'Аппартаменты 1',
                'description' => 'Описание аппартаментов 1',
                'price' => 1500000,
                'price_discount' => 1450000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'apartment-1',
                'h1' => 'Аппартаменты 1',
                'name' => 'ЖК Апартаменты 1',
                'min_area' => 85,
                'on_home_page' => true,
                'short_term_rent' => false,
                'address' => 'Адрес Апартаменты 1',
                'text' => 'Полное описание объекта.',
                'price_per_metre' => 17500.0,
            ]);

        $smallHouse = ObjectModel::query()
            ->create([
                'title' => 'Малосемейки 1',
                'description' => 'Описание малосемеек 1',
                'price' => 600000,
                'price_discount' => 580000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'small-house-1',
                'h1' => 'Малосемейки 1',
                'name' => 'Малосемейки ЖК 1',
                'min_area' => 40,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес Малосемейки 1',
                'text' => 'Полное описание объекта.',
                'price_per_metre' => 15000.0,
            ]);

        $smallHouseRent = ObjectModel::query()
            ->create([
                'title' => 'Малосемейки 1',
                'description' => 'Описание малосемеек 1',
                'price' => 600000,
                'price_discount' => 580000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'small-house-1',
                'h1' => 'Малосемейки 1',
                'name' => 'Малосемейки ЖК 1',
                'min_area' => 40,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес Малосемейки 1',
                'text' => 'Полное описание объекта.',
                'price_per_metre' => 15000.0,
            ]);

        $dormitory = ObjectModel::query()
            ->create([
                'title' => 'Общежитие 1',
                'description' => 'Описание общежития 1',
                'price' => 450000,
                'price_discount' => 400000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'dormitory-1',
                'h1' => 'Общежитие 1',
                'name' => 'Общежитие ЖК 1',
                'min_area' => 30,
                'on_home_page' => false,
                'short_term_rent' => false,
                'address' => 'Адрес Общежитие 1',
                'text' => 'Полное описание объекта.',
                'price_per_metre' => 15000.0,
            ]);

        $penthouses = ObjectModel::query()
            ->create([
                'title' => 'Пентхаусы 1',
                'description' => 'Описание пентхауса 1',
                'price' => 3000000,
                'price_discount' => 2800000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'seo_url' => 'penthouses-1',
                'h1' => 'Пентхаусы 1',
                'name' => 'ЖК Пентхаусы 1',
                'min_area' => 120,
                'on_home_page' => true,
                'short_term_rent' => false,
                'address' => 'Адрес Пентхаусы 1',
                'text' => 'Полное описание объекта.',
                'price_per_metre' => 25000.0,
            ]);

        $penthousesRent = ObjectModel::query()
            ->create([
                'title' => 'Пентхаусы 1',
                'description' => 'Описание пентхауса 1',
                'price' => 3000000,
                'price_discount' => 2800000,
                'type_object' => ObjectTypeEnum::SECONDARY->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'publication_time' => Carbon::now()->getTimestamp(),
                'deal_type' => ObjectDealTypeEnum::RENT->value,
                'seo_url' => 'penthouses-1',
                'h1' => 'Пентхаусы 1',
                'name' => 'ЖК Пентхаусы 1',
                'min_area' => 120,
                'on_home_page' => true,
                'short_term_rent' => false,
                'address' => 'Адрес Пентхаусы 1',
                'text' => 'Полное описание объекта.',
                'price_per_metre' => 25000.0,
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
                    /** @phpstan-ignore-next-line */
                    'category_id' => $kvartiuaCatery->id,
                ],
                [
                    'object_id' => $kvartiua2->id,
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
                        'image_path' => $this->getRandomImageFromS3()
                    ],
                    [
                        'object_id' => $id,
                        'image_path' => $this->getRandomImageFromS3()
                    ],
                    [
                        'object_id' => $id,
                        'image_path' => $this->getRandomImageFromS3()
                    ],
                    [
                        'object_id' => $id,
                        'image_path' => $this->getRandomImageFromS3()
                    ],
                    [
                        'object_id' => $id,
                        'image_path' => $this->getRandomImageFromS3()
                    ]
                ]);
        }


    }
    private function getS3DiskWithNoSslVerification()
    {
        $client = new S3Client([
            'credentials' => [
                'key'    => env('AWS_ACCESS_KEY_ID'),
                'secret' => env('AWS_SECRET_ACCESS_KEY'),
            ],
            'region' => env('AWS_DEFAULT_REGION'),
            'version' => 'latest',
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'http' => [
                'verify' => false,
            ],
        ]);

        $adapter = new \League\Flysystem\AwsS3V3\AwsS3V3Adapter($client, env('AWS_BUCKET'));
        return new Filesystem($adapter);
    }

    private function getRandomImageFromS3()
    {
        $disk = $this->getS3DiskWithNoSslVerification();

        $files = $disk->listContents('', true)
            ->filter(function ($item) {
                return $item['type'] === 'file';
            });

        $filesArray = iterator_to_array($files, false);

        if (empty($filesArray)) {
            return null;
        }

        $randomFile = $filesArray[array_rand($filesArray)];
        return $randomFile['path'];
    }
}
