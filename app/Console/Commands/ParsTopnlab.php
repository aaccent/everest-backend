<?php

namespace App\Console\Commands;

use App\Modules\Account\Models\User;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Location\Models\Area\Area;
use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use App\Modules\Location\Models\objectLocation\ObjectLocation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
    public function handle()
    {
        $this->info('Starting to fetch order IDs...');

        try {
            $countryId = DB::table('location.countries')->insertGetId(
                [
                    'name' => "Россия",
                    'slug'=> 'russia',
                ]
            );
            // Получение списка ID из API
            $response = Http::withOptions([
                'verify' => storage_path('cacert.pem'),
            ])->get('https://agencies-p.topnlab.ru/public/get-ids', [
                'key' => 'b1da8104e15922ef460b19732e1f',
                'type' => 'order',
            ]);

            if ($response->successful()) {
                $ids = $response->json();
//                $this->info('Fetched IDs: ' . implode(', ', $ids));

                foreach ($ids as $id) {
                    $this->info("Fetching details for ID: $id");

                    // Получение деталей для каждого ID из API
                    $detailsResponse = Http::withOptions([
                        'verify' => storage_path('cacert.pem'),
                    ])->get('https://agencies-p.topnlab.ru/public/get-entities', [
                        'id' => $id,
                        'key' => 'b1da8104e15922ef460b19732e1f',
                        'type' => 'order',
                    ]);

                    if ($detailsResponse->successful()) {
                        $details = $detailsResponse->json();

//                        $this->info("Details for ID $id: " . json_encode($details, JSON_UNESCAPED_UNICODE));

                        // Подготовка данных для вставки в базу данных
                        DB::transaction(function () use ($details, $countryId) {
                            foreach ($details as $id => $data) {
//                                dd($data['address_tags']['region_name'] ?? null);
                                // Сохранение пользователя



                                if (isset($data['user'])) {
                                    DB::table('account.users')->updateOrInsert(
                                        ['id' => $data['user']['id']],
                                        [
                                            'name' => $data['user']['name'],
                                            'email' => $data['user']['email'],
                                            'password' => bcrypt("11222222222222"),
                                        ]
                                    );
                                    DB::table('catalog.objects')->updateOrInsert(
                                        [
                                            'title' => $data['firstname'],
                                            'price' => $data['price_from'] % 100, // сделать больше
                                            'price_discount' => $data['price_to']% 100, // сделать больше
                                            'name' => $data['user_department']['departmentsHierarchyTitles'][0],//
                                            'h1' => $data['user']['adv_name'],
                                            'main_img_path' => $data['user']['img_avatar'],
                                            'user_id'=>$data['user']['id'],
                                            'seo_url' => $data['open_source_url'] ?? $data['id'],
                                            'deal_type' => $data['deal_state'] ?? null,
                                            'address' =>  $data['user_department']['address']['street_name'] ?? null,
                                            'type_object' => $data['object_type'],
                                            'description' => fake()->text(100), // поле лишнее
                                        ]
                                    );
                                    $cityId = DB::table('location.cities')->insertGetId(
                                        [
                                            'name' => $data['address_tags']['city_name'] ?? $data['user_department']['address']['city_name'],
                                            'latitude' => $data['user_department']['address']['latitude'],
                                            'longitude' => $data['user_department']['address']['longitude'],
                                            'slug' => fake()->text(100),
                                            'country_id' => $countryId,
                                        ]
                                    );

                                         // city_id нужно переделать, чтобы заблоговременно были созданы списки городов
                                        DB::table('location.areas')->insert(
                                            [
                                                'name' => $data['address_tags']['region_name'] ?? $data['user_department']['address']['region_name'],
                                                'city_id' => $cityId,
                                            ]
                                        );
                                        DB::table('location.object_locations')->insertOrIgnore(
                                            [
                                                'name' => $data['address_tags']['city_name'] ?? $data['user_department']['address']['city_name'],
                                                'latitude' => $data['user_department']['address']['latitude'],
                                                'longitude' => $data['user_department']['address']['longitude'],
                                                'city_id' => $cityId,
                                            ]
                                        );



                                }

                                // Сохранение нового здания
//                                if (isset($data['new_buildings'])) {
//                                    foreach ($data['new_buildings'] as $newBuilding) {
//                                        dd($newBuilding);
////                                        DB::table('catalog.new_buildings')->updateOrInsert(
////                                            ['id' => $newBuilding['id']],
////                                            $newBuilding
////                                        );
//                                    }
//                                }






                                // Сохранение страны
//                                if (isset($data['country'])) {

//                                }

                                // Сохранение местоположения объекта
                            }
                        });

                    } else {
                        $this->error('Failed to fetch details for ID: ' . $id);
                    }
                }
            } else {
                $this->error('Failed to fetch IDs.');
            }
        } catch (\Exception $e) {
            $this->error('Exception: ' . $e->getMessage());
        }

        $this->info('Finished processing.');
    }
}
