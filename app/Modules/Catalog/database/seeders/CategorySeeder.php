<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Type\Type;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $generaType = Type::create([
            'id' => ObjectTypeEnum::GENERA->value,
            'name' => 'genera'
        ]);

        $complexType = Type::create([
            'id' => ObjectTypeEnum::COMPLEX->value,
            'name' => 'complex'
        ]);

        $newBuildingType = Type::create([
            'id' => ObjectTypeEnum::NEW_BUILDING->value,
            'name' => 'new-building'
        ]);

        $secondaryType = Type::create([
            'id' => ObjectTypeEnum::SECONDARY->value,
            'name' => 'secondary'
        ]);

        $categories = [
            [
                'name' => 'Новостройки',
                'seo_url' => 'new-building',
                'type_id' => $newBuildingType->id,
                'children' => [
                    [
                        'name' => 'ЖК ТЕСТОВЫЙ ОДИН',
                        'seo_url' => 'gk-testovyi-odin',
                        'type_id' => $complexType->id,
                        'children' => [
                            [
                                'name' => 'Квартира 1 комнатная',
                                'seo_url' => 'kvartiry-odnakomnatnye',
                                'type_id' => $newBuildingType->id,
                                'children' => [
                                    ['name' => 'квартира 32 кв.м адресс', 'seo_url' => 'kvartira-32-kv-1-et-1-pod', 'type_id' => $newBuildingType->id]
                                ]
                            ],
                            ['name' => 'Квартира 2 комнатная', 'seo_url' => 'kvartira-2-komnatnaya', 'type_id' => $newBuildingType->id],
                            ['name' => 'Квартира 3 комнатная', 'seo_url' => 'kvartira-3-komnatnaya', 'type_id' => $newBuildingType->id],
                        ],
                    ],
                    [
                        'name' => 'ЖК ТЕСТОВЫЙ ДВА',
                        'seo_url' => 'gk-testovyi-dva',
                        'type_id' => $complexType->id,
                        'children' => [
                            ['name' => 'Квартира 1 комнатная', 'seo_url' => 'kvartira-1-komnatnaya', 'type_id' => $newBuildingType->id],
                            ['name' => 'Квартира 2 комнатная', 'seo_url' => 'kvartira-2-komnatnaya', 'type_id' => $newBuildingType->id],
                            ['name' => 'Квартира 3 комнатная', 'seo_url' => 'kvartira-3-komnatnaya', 'type_id' => $newBuildingType->id],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Вторичные',
                'seo_url' => 'secondary',
                'type_id' => $generaType->id,
                'children' => [
                    [
                        'name' => 'Квартира 1 комнатная',
                        'seo_url' => 'kvartira-1-komnatnaya',
                        'type_id' => $generaType->id,
                        'children' => [
                            ['name' => 'квартира 32 кв.м адресс', 'seo_url' => 'kvartira-32-kv', 'type_id' => $generaType->id,]
                        ]
                    ],
                    ['name' => 'Квартира 2 комнатная', 'seo_url' => 'kvartira-2-komnatnaya', 'type_id' => $generaType->id,],
                    ['name' => 'Квартира 3 комнатная', 'seo_url' => 'kvartira-3-komnatnaya', 'type_id' => $generaType->id,],
                ],
            ],
            [
                'name' => 'Дома',
                'seo_url' => 'houses',
                'type_id' => $generaType->id,
                'children' => [
                    ['name' => 'Дом 1', 'seo_url' => 'dom-1', 'type_id' => $generaType->id],
                    ['name' => 'Дом 2', 'seo_url' => 'dom-2', 'type_id' => $generaType->id],
                    ['name' => 'Дом 3', 'seo_url' => 'dom-3', 'type_id' => $generaType->id],
                ],
            ],
            [
                'name' => 'Участки',
                'seo_url' => 'plots',
                'type_id' => $generaType->id,
                'children' => [
                    ['name' => 'Участок 1 адрес', 'seo_url' => 'uchastok-1', 'type_id' => $generaType->id,]
                ],
            ],
            [
                'name' => 'Коммерция',
                'seo_url' => 'commercial',
                'type_id' => $generaType->id,
                'children' => [
                    ['name' => 'Офис', 'seo_url' => 'office', 'type_id' => $generaType->id,],
                    ['name' => 'Склад', 'seo_url' => 'warehouse', 'type_id' => $generaType->id,]
                ],
            ],
        ];

//
//        foreach ($categories as $categoryData) {
//            Category::create($categoryData);
//        }
    }
}
