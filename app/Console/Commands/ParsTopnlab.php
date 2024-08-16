<?php

namespace App\Console\Commands;

use App\Modules\Account\Models\User;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
use App\Modules\Location\Models\Area\Area;
use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use App\Modules\Location\Models\objectLocation\ObjectLocation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ParsTopnlab extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:pars';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to pars topnlanb';

    /**
     * Execute the console command.
     */

    public function __construct()
    {
        parent::__construct();
    }

 /*   public function handle()
    {
        $this->info('Starting to fetch order IDs...');

        $processedIds = []; // Массив для хранения ID обработанных объектов

        try {

            DB::table('location.countries')->updateOrInsert([
                'name' => "Россия",
                'slug' => 'russia',
            ]);

            $countryId = Country::where('slug', 'russia')->first()->id;
            $types = [
                [
                    'name' => 'Новостройки',
                    'seo_title' => 'Новостройки',
                    'seo_url' => 'new-building'
                ],
                [
                    'name' => 'Вторичная недвижимость',
                    'seo_title' => 'Вторичная недвижимость',
                    'seo_url' => 'secondary-housing'
                ]
            ];
            foreach ($types as $type) {
                Type::updateOrInsert(['seo_url' => $type['seo_url']],$type);
            }

            $realtyTypeMap = [
                'flat' => ['Квартира', 1],
                'penthouses' => [
                    'Пентхаус',
                    1,
                ],
                'complexes' => [
                    'Жилые комплексы',
                    1
                ],
                'kvartiua' => [
                    'Квартира',
                    2,
                ],

                'room' => ['Комната', 2],
                'commerce' => ['Коммерция', 2],
                'house' => ['Загородный дом', 2],
                'land' => ['Участок', 2],
                'garage' => ['Машиноместо/гараж', 2],
                'apartment' => ['Аппартаменты', 2],
                'small-house' => ['Малосемейка', 2],
                'dormitory' => ['Общежитие', 2],
                'penthouses' => ['Пентхаус', 2],
            ];

            foreach ($realtyTypeMap as $key => $value) {
                DB::table('catalog.categories')->updateOrInsert([
                    'seo_url' => $key
                ],[
                    'name' => $value[0],
                    'seo_url' => $key,
                    'seo_title' => $value[0],
                    'type_id' => $value[1]
                ]);
            }

            $response = Http::timeout(60)->withOptions([
                'verify' => storage_path('cacert.pem'),
            ])->get('https://agencies-p.topnlab.ru/public/get-ids', [
                'key' => 'b1da8104e15922ef460b19732e1f',
                'type' => 'realty',
            ]);

            if ($response->successful()) {
                $ids = $response->json();
                foreach ($ids as $id) {
                    $this->info("Fetching details for ID: $id");

                    $detailsResponse = Http::timeout(60)->withOptions([
                        'verify' => storage_path('cacert.pem'),
                    ])->get('https://agencies-p.topnlab.ru/public/get-entities', [
                        'id' => $id,
                        'key' => 'b1da8104e15922ef460b19732e1f',
                        'type' => 'realty',

                    ]);

                    if ($detailsResponse->successful()) {
                        $details = $detailsResponse->json();

                        foreach ($details as $id => $data) {

                            if (isset($data['in_ad']) && $data['in_ad'] === true) {
                                $this->info("Processing object ID: $id");

                                DB::transaction(function () use ($data, $countryId, &$processedIds) {
                                    DB::table('account.users')->updateOrInsert(
                                        [
                                            'email' => $data['user']['email']
                                        ],
                                        [
                                            'name' => $data['user']['name'],
                                            'email' => $data['user']['email'],
                                            'password' => bcrypt(fake()->password),
                                        ]);
                                    $userId = DB::table('account.users')->where('email', $data['user']['email'])->first()->id;

                                    $objectId = DB::table('catalog.objects')->insertGetId([
                                        'id_topnlab' => $data['id'],
                                        'title' => $data['ad_title'] ?? "Объект",
                                        'description' => $data['mydescription'],
                                        'h1' => '<h1>' . $data['ad_title'] . '</h1>' ?? '<h1> Новое здание </h1>',
                                        'seo_url' => Str::slug($data['ad_title'], '-'),
                                        'name' => $data['ad_title'],
                                        'min_area' => $data['area_common'],
                                        'type_object' => $data['realty_type'],
                                        'price' => $data['price'],
                                        'price_per_metre' => $data['price_per_meter'],
                                        'user_id' => $userId,
                                        'main_img_path' => $data['photos'][0]['medium_hash'] ?? null,
                                        'deal_type' => $data['action'],
                                        'publication_time' => $data['ad_date'],
                                        'address' => $data['short_address'],
                                        'house_number' => $data['house'],
                                    ]);

                                    foreach ($data['photos'] as $photo) {
                                        DB::table('catalog.objects_gallery')->insert([
                                            'image_path' => $photo['medium_hash'],
                                            'object_id' => $objectId,

                                        ]);
                                    }
                                    DB::table('catalog.objects_gallery')->insert([

                                    ]);
//                                    if ($data['is_new_house'] === true) {
//                                        $newBuildingId = DB::table('catalog.new_buildings')->insertGetId([
//                                            'name' => $data['ad_title'] ?? "Объект",
//                                            'code' => $data['department_id'],
//                                            'cod_category' => $data['user']['direction_ids'],
//                                            'description' => $data['mydescription'],
//                                            'category_id' => Category::where('seo_title', $data['realty_type'])->first()->id,
//                                            'main_img' => $data['photos'][0]['medium_hash'],
//                                            'developer_logo' => $data['photos']['0']['small_hash'],
//                                            'presentation_link' => $data['photos'][0]['large_hash'],
//                                        ]);
//
//                                        DB::table('catalog.new_building_list')->insert([
//                                            'new_building_id' => $newBuildingId,
//                                            'object_id' => $objectId
//                                        ]);
//                                    }

                                    DB::table('catalog.object_category')->insert([
                                        'object_id' => $objectId,
                                        'category_id' => Category::where('seo_url', $data['realty_type'])->first()->id
                                    ]);
                                    $cityName = $data['city_name'] ?? "Неизвестный город";
                                    $slug = Str::slug($cityName, '-') ?: 'unknown-city-' . Str::random(32);
                                    DB::table('location.cities')->updateOrInsert(
                                        [
                                            'slug' =>$slug
                                        ],
                                        [
                                            'name' => $cityName,
                                            'slug' => $slug,
                                            'latitude' => $data['latitude'],
                                            'longitude' => $data['longitude'],
                                            'country_id' => $countryId
                                        ]);
                                    $cityId = DB::table('location.cities')->orderBy('id', 'desc')->value('id');

                                    DB::table('location.areas')->updateOrInsert([
                                        'name' => $data['city_name'] ?? "Неизвестный город",
                                        'city_id' => $cityId,
                                    ]);

                                    // Добавляем ID объекта в массив обработанных ID
                                    $processedIds[] = $objectId;
                                });
                            } else {
                                $this->info("Object ID $id is not in ad and will be skipped.");
                            }
                        }
                    } else {
                        $this->error('Status Code: ' . $detailsResponse->status());
                        $this->error('Failed to fetch details for ID: ' . $id);
                    }
                }

            } else {
                $this->error('Failed to fetch IDs.');
            }
        } catch (\Exception $e) {
            $this->error('Transaction failed for object ID: ' . $data['id'] . '. Error: ' . $e->getMessage());
            throw $e;
        }
        $this->info('Finished processing.');
    } **/
    public function handle()
    {
        $this->info('Starting to fetch order IDs...');

        $processedIds = []; // Массив для хранения ID обработанных объектов

        try {
            $this->initializeDatabase();

            $response = $this->fetchIds();
            if ($response->successful()) {
                $ids = $response->json();
                foreach ($ids as $id) {
                    $this->processId($id, $processedIds);
                }
            } else {
                $this->error('Failed to fetch IDs.');
            }
        } catch (\Exception $e) {
            $this->error('Transaction failed. Error: ' . $e->getMessage());
            throw $e;
        }

        $this->info('Finished processing.');
    }

    private function initializeDatabase()
    {
        $this->info('Initializing database...');

        // Обновление или вставка страны
        DB::table('location.countries')->updateOrInsert([
            'name' => "Россия",
            'slug' => 'russia',
        ]);

        // Обновление или вставка типов недвижимости
        $types = [
            ['name' => 'Новостройки', 'seo_title' => 'Новостройки', 'seo_url' => 'new-building'],
            ['name' => 'Вторичная недвижимость', 'seo_title' => 'Вторичная недвижимость', 'seo_url' => 'secondary-housing']
        ];

        foreach ($types as $type) {
            Type::updateOrInsert(['seo_url' => $type['seo_url']], $type);
        }

        // Обновление или вставка категорий недвижимости
        $realtyTypeMap = [
            'flat' => ['Квартира', 1],
            'penthouses' => ['Пентхаус', 1],
            'complexes' => ['Жилые комплексы', 1],
            'kvartiua' => ['Квартира', 2],
            'room' => ['Комната', 2],
            'commerce' => ['Коммерция', 2],
            'house' => ['Загородный дом', 2],
            'land' => ['Участок', 2],
            'garage' => ['Машиноместо/гараж', 2],
            'apartment' => ['Аппартаменты', 2],
            'small-house' => ['Малосемейка', 2],
            'dormitory' => ['Общежитие', 2],
            'penthouses' => ['Пентхаус', 2],
        ];

        foreach ($realtyTypeMap as $key => $value) {
            DB::table('catalog.categories')->updateOrInsert([
                'seo_url' => $key
            ], [
                'name' => $value[0],
                'seo_url' => $key,
                'seo_title' => $value[0],
                'type_id' => $value[1]
            ]);
        }
    }

    private function fetchIds()
    {
        return Http::timeout(60)->withOptions([
            'verify' => storage_path('cacert.pem'),
        ])->get('https://agencies-p.topnlab.ru/public/get-ids', [
            'key' => 'b1da8104e15922ef460b19732e1f',
            'type' => 'realty',
        ]);
    }

    private function processId($id, &$processedIds)
    {
        $this->info("Fetching details for ID: $id");

        $detailsResponse = $this->fetchDetails($id);
        if ($detailsResponse->successful()) {
            $details = $detailsResponse->json();

            foreach ($details as $id => $data) {
                if (isset($data['in_ad']) && $data['in_ad'] === true) {
                    $this->info("Processing object ID: $id");
                    $this->processObject($data, $processedIds);
                } else {
                    $this->info("Object ID $id is not in ad and will be skipped.");
                }
            }
        } else {
            $this->error('Status Code: ' . $detailsResponse->status());
            $this->error('Failed to fetch details for ID: ' . $id);
        }
    }

    private function fetchDetails($id)
    {
        return Http::timeout(60)->withOptions([
            'verify' => storage_path('cacert.pem'),
        ])->get('https://agencies-p.topnlab.ru/public/get-entities', [
            'id' => $id,
            'key' => 'b1da8104e15922ef460b19732e1f',
            'type' => 'realty',
        ]);
    }

    private function processObject($data, &$processedIds)
    {
        DB::transaction(function () use ($data, &$processedIds) {
            $userId = $this->updateOrInsertUser($data['user']);
            $objectId = $this->insertObject($data, $userId);
            $this->insertPhotos($data['photos'], $objectId);
            $this->updateOrInsertCity($data);
            $this->insertObjectCategory($data, $objectId);

            // Добавляем ID объекта в массив обработанных ID
            $processedIds[] = $objectId;
        });
    }

    private function updateOrInsertUser($userData)
    {
        DB::table('account.users')->updateOrInsert(
            ['email' => $userData['email']],
            [
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => bcrypt(fake()->password),
            ]
        );

        return DB::table('account.users')->where('email', $userData['email'])->first()->id;
    }

    private function insertObject($data, $userId)
    {
        return DB::table('catalog.objects')->insertGetId([
            'id_topnlab' => $data['id'],
            'title' => $data['ad_title'] ?? "Объект",
            'description' => $data['mydescription'],
            'h1' => '<h1>' . ($data['ad_title'] ?? 'Новое здание') . '</h1>',
            'seo_url' => Str::slug($data['ad_title'], '-'),
            'name' => $data['ad_title'],
            'min_area' => $data['area_common'],
            'type_object' => $data['realty_type'],
            'price' => $data['price'],
            'price_per_metre' => $data['price_per_meter'],
            'user_id' => $userId,
            'main_img_path' => $data['photos'][0]['medium_hash'] ?? null,
            'deal_type' => $data['action'],
            'publication_time' => $data['ad_date'],
            'address' => $data['short_address'],
            'house_number' => $data['house'],
        ]);
    }

    private function insertPhotos($photos, $objectId)
    {
        foreach ($photos as $photo) {
            DB::table('catalog.objects_gallery')->insert([
                'image_path' => $photo['medium_hash'],
                'object_id' => $objectId,
            ]);
        }
    }

    private function updateOrInsertCity($data)
    {
        $cityName = $data['city_name'] ?? "Неизвестный город";
        $slug = Str::slug($cityName, '-') ?: 'unknown-city-' . Str::random(32);

        DB::table('location.cities')->updateOrInsert(
            ['slug' => $slug],
            [
                'name' => $cityName,
                'slug' => $slug,
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'country_id' => $this->getCountryId(),
            ]
        );

        $cityId = DB::table('location.cities')->where('slug', $slug)->value('id');
        DB::table('location.areas')->updateOrInsert([
            'name' => $cityName,
            'city_id' => $cityId,
        ]);
    }

    private function insertObjectCategory($data, $objectId)
    {
        $categoryId = Category::where('seo_url', $data['realty_type'])->first()->id;

        DB::table('catalog.object_category')->insert([
            'object_id' => $objectId,
            'category_id' => $categoryId,
        ]);
    }

    private function getCountryId()
    {
        return Country::where('slug', 'russia')->first()->id;
    }

}
