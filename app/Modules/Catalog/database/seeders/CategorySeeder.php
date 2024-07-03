<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Models\Category\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Новостройки',
                'seo_url' => 'new-building',
                'children' => [
                    [
                        'name' => 'ЖК ТЕСТОВЫЙ ОДИН',
                        'seo_url' => 'gk-testovyi-odin',
                        'children' => [
                            [
                                'name' => 'Квартира 1 комнатная',
                                'seo_url' => 'kvartiry-odnakomnatnye',
                                'children' => [
                                    ['name' => 'квартира 32 кв.м адресс', 'seo_url' => 'kvartira-32-kv-1-et-1-pod']
                                ]
                            ],
                            ['name' => 'Квартира 2 комнатная', 'seo_url' => 'kvartira-2-komnatnaya'],
                            ['name' => 'Квартира 3 комнатная', 'seo_url' => 'kvartira-3-komnatnaya'],
                        ],
                    ],
                    [
                        'name' => 'ЖК ТЕСТОВЫЙ ДВА',
                        'seo_url' => 'gk-testovyi-dva',
                        'children' => [
                            ['name' => 'Квартира 1 комнатная', 'seo_url' => 'kvartira-1-komnatnaya'],
                            ['name' => 'Квартира 2 комнатная', 'seo_url' => 'kvartira-2-komnatnaya'],
                            ['name' => 'Квартира 3 комнатная', 'seo_url' => 'kvartira-3-komnatnaya'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Вторичные',
                'seo_url' => 'secondary',
                'children' => [
                    [
                        'name' => 'Квартира 1 комнатная',
                        'seo_url' => 'kvartira-1-komnatnaya',
                        'children' => [
                            ['name' => 'квартира 32 кв.м адресс', 'seo_url' => 'kvartira-32-kv']
                        ]
                    ],
                    ['name' => 'Квартира 2 комнатная', 'seo_url' => 'kvartira-2-komnatnaya'],
                    ['name' => 'Квартира 3 комнатная', 'seo_url' => 'kvartira-3-komnatnaya'],
                ],
            ],
            [
                'name' => 'Дома',
                'seo_url' => 'houses',
                'children' => [
                    ['name' => 'Дом 1', 'seo_url' => 'dom-1'],
                    ['name' => 'Дом 2', 'seo_url' => 'dom-2'],
                    ['name' => 'Дом 3', 'seo_url' => 'dom-3'],
                ],
            ],
            [
                'name' => 'Участки',
                'seo_url' => 'plots',
                'children' => [
                    ['name' => 'Участок 1 адрес', 'seo_url' => 'uchastok-1']
                ],
            ],
            [
                'name' => 'Коммерция',
                'seo_url' => 'commercial',
                'children' => [
                    ['name' => 'Офис', 'seo_url' => 'office'],
                    ['name' => 'Склад', 'seo_url' => 'warehouse']
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }
    }
}
