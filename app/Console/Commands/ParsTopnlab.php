<?php

namespace App\Console\Commands;

use App\Modules\Account\Models\User;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
use App\Modules\Location\Models\Area\Area;
use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use Aws\S3\S3Client;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Async\Pool;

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


    public function handle()
    {
        $this->info('Starting to fetch order IDs...');

        $processedIds = [];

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

        Country::updateOrCreate(
            ['slug' => 'russia'],
            ['name' => 'Россия']
        );

        $types = [
            ['name' => 'Новостройки', 'seo_title' => 'Новостройки', 'seo_url' => 'new-building'],
            ['name' => 'Вторичная недвижимость', 'seo_title' => 'Вторичная недвижимость', 'seo_url' => 'secondary-housing'],
            ['name' => 'Дома', 'seo_title' => 'Дома', 'seo_url' => 'house'],
            ['name' => 'Участок', 'seo_title' => 'Участок', 'seo_url' => 'plot'],
            ['name' => 'Коммерция', 'seo_title' => 'Коммерция', 'seo_url' => 'commercial'],
        ];

        foreach ($types as $type) {
            Type::updateOrInsert(['seo_url' => $type['seo_url']], $type);
        }

        $realtyTypeMap = [
            'flat' => ['Квартира', 1],
            'penthouses' => ['Пентхаус', 1],
            'complexes' => ['Жилые комплексы', 1],
            'kvartira' => ['Квартира', 2],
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
            Category::updateOrCreate([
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
        return Http::retry(3, 500)
            ->timeout(60)
            ->withOptions([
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
//            $children = []; //Массив для хранения дочерних PID
            foreach ($details as $id => $data) {
                if (isset($data['in_ad']) && $data['in_ad'] === true) {
                    $this->info("Processing object ID: $id");

                    // Чистый php   https://www.php.net/manual/en/function.pcntl-fork.php

//                    $pid = pcntl_fork();
//                    if ($pid == -1) {
//                        $this->error('Could not create child process.');
//                    } elseif ($pid) {
//                        $children[] = $pid; // Сохраняем PID дочернего процесса
//                    } else {
//
//                        $this->processObject($data, $processedIds);
//                        exit(0); // выход после обработки
//                    // Дождаться завершения всех дочерних процессов.
//                    foreach ($children as $child) {
//                        pcntl_waitpid($child, $status); // используем  pcntl_waitpid для ожидания каждого дочернего процесса.
//                    }
//                    }

                    $this->processObject($data, $processedIds);

                    // https://github.com/spatie/async

//                      $pool = Pool::create();
//                      $results = [];
//                      foreach ($array as $item) {
//                          $pool->add(function () use ($item) {
//                              return (new self())->processObject($data, $processedIds);
//                          })->then(
//                              function ($output) use (&$results) {
//                                  $results[] = $output; // Collect the output
//                              }
//                          );
//                      }
//
//                      $pool->wait();
//
//                      foreach ($results as $result) {
//                          echo $result;
//                      }

                } else {
                    $this->info("Object ID $id is not in ad and will be skipped.");
                }
            }
        }

        if ($detailsResponse->serverError()) {
            $this->error('Status Code: ' . $detailsResponse->status());
            $this->error('Failed to fetch details for ID: ' . $id);
        }

    }

    private function fetchDetails($id)
    {
        return Http::retry(3, 500)
            ->timeout(60)
            ->withOptions([
                'verify' => storage_path('cacert.pem'),
            ])->get('https://agencies-p.topnlab.ru/public/get-entities', [
                'id' => $id,
                'key' => 'b1da8104e15922ef460b19732e1f',
                'type' => 'realty',
            ]);
    }

    private function processObject($data, &$processedIds)
    {
        DB::beginTransaction();
        try {
            $existingObject = ObjectModel::where('external_id', $data['id'])->first();

            if ($existingObject) {
                $this->info("Object with external_id {$data['id']} already exists. Skipping...");
                return;
            }

            $userId = $this->updateOrInsertUser($data['user']);
            $objectId = $this->insertObject($data, $userId);
            $this->insertPhotos($data['photos'], $objectId);
            $this->updateOrInsertCity($data);
            $this->insertObjectCategory($data, $objectId);

            $processedIds[] = $objectId;

            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();

            $this->error($exception->getMessage());
        }
    }

    private function updateOrInsertUser($userData)
    {
        $user = User::updateOrCreate(
            ['email' => $userData['email']],
            [
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make(fake()->password),
            ]
        );

        return $user->id;
    }

    private function insertObject($data, $userId)
    {
        ObjectModel::setAdditionalData(
            [
                'floor' => $data['floor'],
                'square_kitchen' => $data['area_kitchen'],
                'floors' => $data['floors'],
                'floors_flat' => $data['floors_flat']
            ]
        );
        return ObjectModel::create([
            'external_id' => $data['id'],
            'title' => ($data['ad_title'] ?? "Объект") . ' ' . $data['id'],
            'description' => $data['mydescription'],
            'price_discount' => $data['price'],
            'h1' => '<h1>' . ($data['ad_title'] ?? 'Новое здание') . ' ' . $data['id'] . '</h1>',
            'seo_url' => Str::slug(($data['ad_title'] ?? 'Новое здание') . ' ' . $data['id']),
            'name' => ($data['ad_title'] ?? "Новое здание") . ' ' . $data['id'],
            'min_area' => $data['area_common'],
            'type_object' => $data['is_new_house'] === true ? ObjectTypeEnum::NEW_BUILDING->value : ObjectTypeEnum::SECONDARY->value,
            'price' => $data['price'],
            'price_per_metre' => $data['price_per_meter'],
            'user_id' => $userId,
            'main_img_path' => $data['photos'][0]['medium_hash'] ?? null,
            'deal_type' => $data['action'],
            'publication_time' => $data['ad_date'],
            'address' => $data['short_address'],
            'house_number' => $data['house'],
        ])->id;
    }

    private function insertPhotos($photos, $objectId)
    {
        $s3Client = new S3Client([
            'version' => 'latest',
            'region' => env('AWS_DEFAULT_REGION'),
            'credentials' => [
                'key' => env('AWS_ACCESS_KEY_ID'),
                'secret' => env('AWS_SECRET_ACCESS_KEY'),
            ],
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'http' => [
                'verify' => false,
            ],
        ]);

        foreach ($photos as $photo) {
            $photoUrl = $photo['medium_hash'];
            $fileName = 'images/' . Str::random(40) . '.png';

            try {
                $response = Http::withOptions([
                    'verify' => false //TODO: refactoring this
                ])->get($photoUrl);

                if ($response->failed()) {
                    continue;
                }
                $content = $response->body();
                $result = $s3Client->putObject([
                    'Bucket' => env('AWS_BUCKET'),
                    'Key' => $fileName,
                    'Body' => $content,
                    'ACL' => 'public-read',
                ]);

                if ($result) {
                    $s3Url = $result['ObjectURL'];

                    ObjectGallery::create([
                        'image_path' => $s3Url,
                        'object_id' => $objectId,
                    ]);
                } else {
                    Log::error("Failed to upload file from URL: " . $photoUrl . " to S3 path: " . $fileName);
                }
            } catch (\Exception $e) {
                Log::error($e->getMessage());
            }
        }

    }

    private function updateOrInsertCity($data)
    {
        $cityName = $data['city_name'] ?? "Неизвестный город";
        $slug = Str::slug($cityName, '-') ?: 'unknown-city-' . Str::random(32);

        $city = City::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $cityName,
                'slug' => $slug,
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'country_id' => $this->getCountryId(),
            ]
        );

        Area::updateOrCreate([
            'name' => $cityName,
            'city_id' => $city->id,
        ]);
    }

    private function insertObjectCategory($data, $objectId)
    {
        $categoryId = isset($data['is_new_house'])
            ? Category::where('seo_url', $data['realty_type'])->first()->id
            : Category::where('seo_url', 'kvartira')->first()->id;

        ObjectCategory::create([
            'object_id' => $objectId,
            'category_id' => $categoryId,
        ]);
    }

    private function getCountryId()
    {
        return Country::where('slug', 'russia')->first()->id;
    }

}
