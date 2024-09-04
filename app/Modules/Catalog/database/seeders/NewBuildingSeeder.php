<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Catalog\Models\Object\ObjectModel;
use Aws\S3\S3Client;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;
use League\Flysystem\Filesystem;
use League\Flysystem\AwsS3v3\AwsS3Adapter;


class NewBuildingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * @throws \Exception
     */
    public function run(): void
    {
        foreach ($this->getCategories() as $categoryData) {
            Category::create($categoryData);
        }

        $categoryComplex = Category::where('seo_url', 'complexes')->first();
        if (!$categoryComplex) {
            throw new \Exception('Категория "Жилые комплексы" не найдена');
        }

        $newBuildings = [
            [
                'name' => 'ЖК ТЕСТОВЫЙ ОДИН',
                'code' => 'gk-testovyi-odin',
                'cod_category' => 'complex',
                'main_img' => $this->getRandomImageFromS3(),
                'description' => 'Description for ЖК ТЕСТОВЫЙ ОДИН',
                'developer_logo' => 'path_to_logo_1.jpg',
                'presentation_link' => 'path_to_presentation_1.pdf',
                'category_id' => $categoryComplex->id,
                'on_home_page' => true,
            ],
            [
                'name' => 'ЖК ТЕСТОВЫЙ ДВА',
                'code' => 'gk-testovyi-dva',
                'cod_category' => 'complex',
                'main_img' => $this->getRandomImageFromS3(),
                'description' => 'Description for ЖК ТЕСТОВЫЙ ДВА',
                'developer_logo' => 'path_to_logo_2.jpg',
                'presentation_link' => 'path_to_presentation_2.pdf',
                'category_id' => $categoryComplex->id,
                'on_home_page' => true,
            ],
            [
                'name' => 'ЖК ТЕСТОВЫЙ ТРИ',
                'code' => 'gk-testovyi-tri',
                'cod_category' => 'complex',
                'main_img' => $this->getRandomImageFromS3(),
                'description' => 'Description for ЖК ТЕСТОВЫЙ ТРИ',
                'developer_logo' => 'path_to_logo_3.jpg',
                'presentation_link' => 'path_to_presentation_3.pdf',
                'category_id' => $categoryComplex->id,
                'on_home_page' => false,
            ]
        ];

        foreach ($newBuildings as $buildingData) {
            $building = NewBuilding::create($buildingData);
            $this->createObjects($building, $buildingData['name']);
        }

    }

    private function createObjects($building, $buildingName): void
    {
        $objects = [
            [
                'title' => 'Квартира 1 однокомнатная в ' . $buildingName,
                'name' => '1 - комнатные',
                'min_area' => 40,
                'description' => 'Описание этой квартиры 1 комнатной в ' . $buildingName,
                'price' => 85000,
                'price_discount' => 85000,
                'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                'main_img_path' => $this->getRandomImageFromS3(1),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'house_number' => '1',
                'section' => '1',
                'images' => $this->getRandomImagesFromS3(4),
                'price_per_metre' => 17000.0,
                'text' => 'Полное описание объекта.',
                'address' => 'Адрес 1',
                'h1' => '1 - комнатные',
            ],
            [
                'title' => 'Квартира 2 однокомнатная в ' . $buildingName,
                'name' => '2 - комнатные',
                'min_area' => 55,
                'description' => 'Описание этой квартиры 2 комнатной в ' . $buildingName,
                'price' => 95000,
                'price_discount' => 90000,
                'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'house_number' => '1',
                'section' => '1',
                'images' => $this->getRandomImagesFromS3(4),
                'price_per_metre' => 17000.0,
                'text' => 'Полное описание объекта.',
                'address' => 'Адрес 1',
                'h1' => '2 - комнатные',
            ],
            [
                'title' => 'Квартира 3 однокомнатная ЖК ' . $buildingName,
                'name' => '3 - комнатные',
                'min_area' => 70,
                'description' => 'Описание этой квартиры 3 комнатной в ' . $buildingName,
                'price' => 105000,
                'price_discount' => 100000,
                'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'house_number' => '2',
                'section' => '1',
                'images' => $this->getRandomImagesFromS3(4),
                'price_per_metre' => 17000.0,
                'text' => 'Полное описание объекта.',
                'address' => 'Адрес 1',
                'h1' => '3 - комнатные',
            ],
            [
                'title' => 'Квартира студия ЖК в ' . $buildingName,
                'name' => 'Студии',
                'min_area' => 20,
                'description' => 'Описание квартиры студии в ' . $buildingName,
                'price' => 115000,
                'price_discount' => 110000,
                'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                'main_img_path' => $this->getRandomImageFromS3(),
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'house_number' => '2',
                'section' => '2',
                'images' => $this->getRandomImagesFromS3(4),
                'price_per_metre' => 17000.0,
                'text' => 'Полное описание объекта.',
                'address' => 'Адрес 1',
                'h1' => 'Студии',
            ]
        ];

        foreach ($objects as $objectData) {
            $images = $objectData['images'];
            unset($objectData['images']);

            $object = ObjectModel::create($objectData);

            foreach ($images as $imagePath) {
                ObjectGallery::create([
                    'object_id' => $object->id,
                    'image_path' => $imagePath,
                ]);
            }

            NewBuildingList::create([
                'new_building_id' => $building->id,
                'object_id' => $object->id,
            ]);
        }

        $this->createCategoryObjects();
    }

    private function createCategoryObjects(): void
    {
        $categories = Category::whereIn('seo_url', ['apartments', 'penthouses'])->get();
        $objectCategoryData = [];

        foreach ($categories as $category) {
            $objects = [
                [
                    'title' => $category->name . ' 1',
                    'description' => 'Описание не жк' . $category->name . ' 1',
                    'price' => 120000,
                    'price_discount' => 115000,
                    'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                    'main_img_path' => $this->getRandomImageFromS3(),
                    'deal_type' => ObjectDealTypeEnum::SALE->value,
                ],
                [
                    'title' => $category->name . ' 2',
                    'description' => 'Описание не жк' . $category->name . ' 2',
                    'price' => 130000,
                    'price_discount' => 125000,
                    'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                    'main_img_path' => $this->getRandomImageFromS3(),
                    'deal_type' => ObjectDealTypeEnum::SALE->value,
                ]
            ];

            foreach ($objects as $objectData) {
                $object = ObjectModel::create($objectData);

                $objectCategoryData[] = [
                    'object_id' => $object->id,
                    'category_id' => $category->id,
                ];
            }
        }

        ObjectCategory::query()->insert($objectCategoryData);
    }

    private function getCategories(): array
    {
        return [
            [
                'name' => 'Квартиры',
                'seo_title' => 'Квартиры',
                'seo_url' => 'apartments',
                'type_id' => ObjectTypeEnum::NEW_BUILDING->value
            ],
            [
                'name' => 'Пентхаусы',
                'seo_title' => 'Пентхаусы',
                'seo_url' => 'penthouses',
                'type_id' => ObjectTypeEnum::NEW_BUILDING->value
            ],
            [
                'name' => 'Жилые комплексы',
                'seo_title' => 'Жилые комплексы',
                'seo_url' => 'complexes',
                'type_id' => ObjectTypeEnum::NEW_BUILDING->value
            ],
        ];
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

        $adapter = new AwsS3V3Adapter($client, env('AWS_BUCKET'));
        return new Filesystem($adapter);
    }

    private function getRandomImageFromS3($name = null)
    {
        $disk = $this->getS3DiskWithNoSslVerification();

        $files = $disk->listContents('', true)
            ->filter(function ($item) {
                return $item['type'] === 'file';
            });

        $filesArray = iterator_to_array($files, false);

        if ($name !== null) {
            foreach ($filesArray as $file) {
                if (basename($file['path']) === $name) {
                    return $file['path'];
                }
            }

            return null;
        }
        if (empty($filesArray)) {
            return null;
        }

        $randomFile = $filesArray[array_rand($filesArray)];

        return $randomFile['path'];
    }

    private function getRandomImagesFromS3(int $count = 4)
    {
        $images = [];

        for ($i = 0; $i < $count; $i++) {
            $images[] = $this->getRandomImageFromS3();
        }

        return $images;
    }
}
