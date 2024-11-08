<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingBuildingProgress;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingGallery;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\TypeOfLayout\TypeOfLayout;
use App\Modules\Tool\Models\Tag\ObjectTag;
use App\Modules\Tool\Models\Tag\Tag;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;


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
                'main_img' => '/images/jk1.png',
                'description' => 'Description for ЖК ТЕСТОВЫЙ ОДИН',
                'developer_logo' => 'path_to_logo_1.jpg',
                'presentation_link' => 'path_to_presentation_1.pdf',
                'category_id' => $categoryComplex->id,
                'on_home_page' => true,
                'latitude' => 53.740627,
                'longitude' => 91.442516,
                'status' => Carbon::now()->addYear(2)->toDateTimeString(),
                'gen_plan_img' => '/images/genplan1.jpg'

            ],
            [
                'name' => 'ЖК ТЕСТОВЫЙ ДВА',
                'code' => 'gk-testovyi-dva',
                'cod_category' => 'complex',
                'main_img' => '/images/jk2.png',
                'description' => 'Description for ЖК ТЕСТОВЫЙ ДВА',
                'developer_logo' => 'path_to_logo_2.jpg',
                'presentation_link' => 'path_to_presentation_2.pdf',
                'category_id' => $categoryComplex->id,
                'on_home_page' => true,
                'latitude' => 53.738177,
                'longitude' => 91.415366,
                'status' => Carbon::now()->addYear(1)->toDateTimeString(),
                'gen_plan_img' => '/images/genplan2.jpg'
            ],
            [
                'name' => 'ЖК ТЕСТОВЫЙ ТРИ',
                'code' => 'gk-testovyi-tri',
                'cod_category' => 'complex',
                'main_img' => '/images/jk3.png',
                'description' => 'Description for ЖК ТЕСТОВЫЙ ТРИ',
                'developer_logo' => 'path_to_logo_3.jpg',
                'presentation_link' => 'path_to_presentation_3.pdf',
                'category_id' => $categoryComplex->id,
                'on_home_page' => false,
                'latitude' => 53.740002,
                'longitude' => 91.410534,
                'status' => Carbon::now()->addYear(3)->toDateTimeString(),
                'gen_plan_img' => '/images/genplan3.jpg'
            ]
        ];

        foreach ($newBuildings as $buildingData) {
            $building = NewBuilding::create($buildingData);
            $this->createObjects($building, $buildingData['name'], $buildingData['latitude'], $buildingData['longitude']);
        }

        $newBuildings = NewBuilding::query()->get();


        $tagsId = [];
        for ($i = 1; $i < 10; $i++) {
            $title = Str::random(5);

            $tagsId[] = Tag::query()->create(['name' => $title])->id;
        }

        foreach ($newBuildings as $newBuilding) {
            ObjectTag::query()
                ->create([
                    'tag_id' => $tagsId[array_rand($tagsId)],
                    'instance_id' => $newBuilding->id,
                    'instance_type' => $newBuilding->getMorphClass()
                ]);

            NewBuildingGallery::insert([
                [
                    'image_path' => "/images/new_building-" . $newBuilding->id . '-1.jpg',
                    'new_building_id' => $newBuilding->id
                ],
            ]);
        }

        $this->setUpTypeOfLayotes();
        $this->setUpObjectToTypeOfLayotes();
        $this->setUpBlockConstruction();

    }

    private function createObjects($building, $buildingName, $latitude, $longitude): void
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
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'house_number' => '1',
                'section' => '1',
                'price_per_metre' => 17000.0,
                'text' => 'Полное описание объекта.',
                'address' => 'Адрес 1',
                'h1' => '1 - комнатные',
                'latitude' => $latitude,
                'longitude' => $longitude,
                'seo_url' => Str::slug('Квартира 1 однокомнатная в ' . $buildingName),
            ],
            [
                'title' => 'Квартира 2 однокомнатная в ' . $buildingName,
                'name' => '2 - комнатные',
                'min_area' => 55,
                'description' => 'Описание этой квартиры 2 комнатной в ' . $buildingName,
                'price' => 95000,
                'price_discount' => 90000,
                'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'house_number' => '1',
                'section' => '1',
                'price_per_metre' => 17000.0,
                'text' => 'Полное описание объекта.',
                'address' => 'Адрес 1',
                'h1' => '2 - комнатные',
                'latitude' => $latitude,
                'longitude' => $longitude,
                'seo_url' => Str::slug('Квартира 2 однокомнатная в ' . $buildingName),
            ],
            [
                'title' => 'Квартира 3 однокомнатная ЖК ' . $buildingName,
                'name' => '3 - комнатные',
                'min_area' => 70,
                'description' => 'Описание этой квартиры 3 комнатной в ' . $buildingName,
                'price' => 105000,
                'price_discount' => 100000,
                'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'house_number' => '2',
                'section' => '1',
                'price_per_metre' => 17000.0,
                'text' => 'Полное описание объекта.',
                'address' => 'Адрес 1',
                'h1' => '3 - комнатные',
                'latitude' => $latitude,
                'longitude' => $longitude,
                'seo_url' => Str::slug('Квартира 3 однокомнатная в ' . $buildingName),
            ],
            [
                'title' => 'Квартира студия ЖК в ' . $buildingName,
                'name' => 'Студии',
                'min_area' => 20,
                'description' => 'Описание квартиры студии в ' . $buildingName,
                'price' => 115000,
                'price_discount' => 110000,
                'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                'deal_type' => ObjectDealTypeEnum::SALE->value,
                'house_number' => '2',
                'section' => '2',
                'price_per_metre' => 17000.0,
                'text' => 'Полное описание объекта.',
                'address' => 'Адрес 1',
                'h1' => 'Студии',
                'latitude' => $latitude,
                'longitude' => $longitude,
                'seo_url' => Str::slug('Квартира студия ЖК в  ' . $buildingName),
            ]
        ];

        foreach ($objects as $objectData) {
            $object = ObjectModel::create($objectData);

            $images = [
                "/images/object-" . $object->id . '-1.png',
                '/images/object-' . $object->id . '-2.png',
            ];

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

    function generateRandomCoordinatesAbakan(): array
    {
        $earthRadius = 6371000;
        $randomDistance = mt_rand(0, 5000);
        $randomAngle = mt_rand(0, 360);

        $deltaLatitude = $randomDistance * cos(deg2rad($randomAngle)) / $earthRadius;
        $newLatitude = 53.717 + rad2deg($deltaLatitude);

        $deltaLongitude = $randomDistance * sin(deg2rad($randomAngle)) / ($earthRadius * cos(deg2rad(53.717)));
        $newLongitude = 91.429 + rad2deg($deltaLongitude);

        return [
            'latitude' => $newLatitude,
            'longitude' => $newLongitude,
        ];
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
                    'deal_type' => ObjectDealTypeEnum::SALE->value,
                    'price_per_metre' => 17000.0,
                    'seo_url' => Str::slug('квартира не жк' . $category->name . ' 1'),
                ],
                [
                    'title' => $category->name . ' 2',
                    'description' => 'Описание не жк' . $category->name . ' 2',
                    'price' => 130000,
                    'price_discount' => 125000,
                    'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                    'deal_type' => ObjectDealTypeEnum::SALE->value,
                    'price_per_metre' => 17000.0,
                    'seo_url' => Str::slug('квартира не жк' . $category->name . ' 2'),
                ]
            ];

            foreach ($objects as $objectData) {
                $randomCoordinates = $this->generateRandomCoordinatesAbakan();

                $objectData['latitude'] = $randomCoordinates['latitude'];
                $objectData['longitude'] = $randomCoordinates['longitude'];

                $object = ObjectModel::create($objectData);

                $images = [
                    '/images/' . strtolower($category->name) . '-' . $object->id . '-1.png',
                    '/images/' . strtolower($category->name) . '-' . $object->id . '-2.png',
                ];

                foreach ($images as $imagePath) {
                    ObjectGallery::create([
                        'object_id' => $object->id,
                        'image_path' => $imagePath,
                    ]);
                }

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
                'type_id' => ObjectTypeEnum::NEW_BUILDING->value,
                'icon_url' => '/images/Rectangle 1909.png',
            ],
            [
                'name' => 'Пентхаусы',
                'seo_title' => 'Пентхаусы',
                'seo_url' => 'penthouses',
                'type_id' => ObjectTypeEnum::NEW_BUILDING->value,
                'icon_url' => '/images/Rectangle 1909 (8).png',
            ],
            [
                'name' => 'Жилые комплексы',
                'seo_title' => 'Жилые комплексы',
                'seo_url' => 'complexes',
                'type_id' => ObjectTypeEnum::NEW_BUILDING->value,
                'icon_url' => '/images/Rectangle 1909 (7).png',
            ],
        ];
    }

    private function setUpTypeOfLayotes()
    {
        $newBuildings = NewBuilding::all();

        foreach ($newBuildings as $newBuilding) {
            TypeOfLayout::query()
                ->create([
                    'new_building_id' => $newBuilding->id,
                    'name' => 'тип' . random_int(1, 100),
                    'layout_path' => '/type-of-layouts/template-1.png'
                ]);

            TypeOfLayout::query()
                ->create([
                    'new_building_id' => $newBuilding->id,
                    'name' => 'тип' . random_int(1, 100),
                    'layout_path' => '/type-of-layouts/template-2.png'
                ]);

            TypeOfLayout::query()
                ->create([
                    'new_building_id' => $newBuilding->id,
                    'name' => 'тип' . random_int(1, 100),
                    'layout_path' => '/type-of-layouts/template-3.png'
                ]);
        }
    }

    private function setUpObjectToTypeOfLayotes()
    {
        $newBuildings = NewBuilding::all();

        foreach ($newBuildings as $newBuilding) {
            $typeOfLayout = TypeOfLayout::query()->where('new_building_id', $newBuilding->id)->get()->pluck('id')->toArray();

            $objects = $newBuilding->objects;

            foreach ($objects as $object) {
                $object->update([
                    'type_of_layout_id' => $typeOfLayout[array_rand($typeOfLayout)],
                ]);
            }
        }
    }

    private function setUpBlockConstruction()
    {
        $newBuildings = NewBuilding::all();

        foreach ($newBuildings as $newBuilding) {

            for ($x = 1; $x <= 3; $x++) {
                NewBuildingBuildingProgress::query()
                    ->create([
                        'new_building_id' => $newBuilding->id,
                        'image_path' => "/images/block-$x.jpg",
                        'date' => Carbon::now()->subQuarters($x)->subYears($x)
                    ]);
            }
        }
    }
}
