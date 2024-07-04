<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Database\Seeder;

class SecondarySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Квартиры',
                'seo_url' => 'kvartiua',
                'type_id' => ObjectTypeEnum::SECONDARY->value,
                'children' => [
                    [
                        'name' => 'Квартира 1 комнатная',
                        'seo_url' => 'kvartiry-odnakomnatnye',
                        'type_id' => null,
                        'children' => [
                            [
                                'name' => 'квартира 32 кв.м адресс',
                                'seo_url' => 'kvartira-32-kv-1-et-1-pod',
                            ]
                        ]
                    ],
                ]
            ]
        ];

        ObjectModel::query()
            ->create([
                'title' => 'Вторичное жилье 1',
                'description' => 'Описаание вторичного жилья 1',
                'price' => 850000,
                'price_discount' => 850000,
                'type_object' => ObjectTypeEnum::SECONDARY->value
            ]);

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }
    }

}
