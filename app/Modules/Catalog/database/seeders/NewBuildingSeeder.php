<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Database\Seeder;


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
            ]
        ];

        foreach ($newBuildings as $buildingData) {
            $building = NewBuilding::create($buildingData);
            $this->createObjects($building);
        }

    }

    private function createObjects($building): void
    {
        $objects = [
            [
                'title' => 'Квартира 1 однокомнатная',
                'description' => 'Описание этой квартиры 1 комнатной',
                'price' => 85000,
                'price_discount' => 85000,
                'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                'main_img_path' => '/images/kvartiry-dvyxcomnatnya'
            ],
            [
                'title' => 'Квартира 2 однокомнатная',
                'description' => 'Описание этой квартиры 2 комнатной',
                'price' => 95000,
                'price_discount' => 90000,
                'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                'main_img_path' => '/images/kvartiry-odnakomnatnye.png'
            ],
            [
                'title' => 'Квартира 3 однокомнатная',
                'description' => 'Описание этой квартиры 3 комнатной',
                'price' => 105000,
                'price_discount' => 100000,
                'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                'main_img_path' => '/images/room.png'
            ],
            [
                'title' => 'Квартира студия',
                'description' => 'Описание квартиры студии',
                'price' => 115000,
                'price_discount' => 110000,
                'type_object' => ObjectTypeEnum::NEW_BUILDING->value,
                'main_img_path' => '/images/kvartiry-odnakomnatnye.png'
            ]
        ];

        foreach ($objects as $objectData) {
            $object = ObjectModel::create($objectData);

            NewBuildingList::create([
                'new_building_id' => $building->id,
                'object_id' => $object->id,
            ]);
        }
    }

    private function getCategories(): array
    {
        return [
            [
                'name' => 'Квартиры',
                'seo_title' => 'apartments',
                'seo_url' => 'apartments',
                'type_id' => ObjectTypeEnum::NEW_BUILDING->value
            ],
            [
                'name' => 'Пентхаусы',
                'seo_title' => 'penthouses',
                'seo_url' => 'penthouses',
                'type_id' => ObjectTypeEnum::NEW_BUILDING->value
            ],
            [
                'name' => 'Жилые комплексы',
                'seo_title' => 'complexes',
                'seo_url' => 'complexes',
                'type_id' => ObjectTypeEnum::NEW_BUILDING->value
            ],
        ];
    }
}
