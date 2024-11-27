<?php

namespace App\Console\Commands;

use App\Modules\Account\Models\User;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
use App\Modules\Filter\Models\CustomField\CustomField;
use App\Modules\Filter\Models\CustomField\CustomFieldAnswer;
use App\Modules\Filter\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Location\Models\Area\Area;
use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use App\Modules\Tool\Enum\Filter\CategoryFieldTypeEnum;
use Aws\S3\S3Client;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Modules\Tool\Enum\Filter\CustomFieldSlugEnum;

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

    protected $timeout = 3600;

    protected $slugs = [];

    public function handle()
    {
        $excludedValuesForSlugs = ['price'];
        $allCases = CustomFieldSlugEnum::cases();
        $this->slugs = array_map(function ($case) {
            return $case->value;
        }, array_filter($allCases, function ($case) use ($excludedValuesForSlugs) {
            return !in_array($case->value, $excludedValuesForSlugs);
        }));
        $this->slugs = array_values($this->slugs);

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
            'flat' => ['Квартиры', 1],
            'penthouses' => ['Пентхаусы', 1],
            'complexes' => ['Жилые комплексы', 1],
            'kvartira' => ['Квартиры', 2],
            'room' => ['Комнатаы', 2],
            'commerce' => ['Коммерция', 2],
//            'house' => ['Загородный дом', 2],
//            'land' => ['Участок', 2],
//            'garage' => ['Машиноместо/гараж', 2],
//            'apartment' => ['Аппартаменты', 2],
//            'small-house' => ['Малосемейка', 2],
//            'dormitory' => ['Общежитие', 2],
//            'penthouses' => ['Пентхаус', 2],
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
        if ($detailsResponse != null) {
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
            }

            if ($detailsResponse->serverError()) {
                $this->error('Status Code: ' . $detailsResponse->status());
                $this->error('Failed to fetch details for ID: ' . $id);
            }
        }
    }

    private function fetchDetails($id)
    {
        try {
            return Http::retry(3, 500)
                ->timeout(60)
                ->withOptions([
                    'verify' => storage_path('cacert.pem'),
                ])->get('https://agencies-p.topnlab.ru/public/get-entities', [
                    'id' => $id,
                    'key' => 'b1da8104e15922ef460b19732e1f',
                    'type' => 'realty',
                ]);
        } catch (\Illuminate\Http\Client\RequestException $e) {
            return null;
        }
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

            return $objectId;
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
        $rooms = $this->getRooms($data['rooms']);

        $values = $this->prepareObjectValues($data, $rooms);

        $objectType = 0;
        if ($data['realty_type'] == 'house' || $data['realty_type'] == 'land' || $data['realty_type'] == 'garage') {
            $objectType = match ($data['realty_type']) {
                'house' => ObjectTypeEnum::HOUSE->value,
                'garage' => ObjectTypeEnum::GARAGE->value,
                'land' => ObjectTypeEnum::PLOT->value,
            };
        } else {
            $objectType = $data['is_new_house'] === true ? ObjectTypeEnum::NEW_BUILDING->value : ObjectTypeEnum::SECONDARY->value;
        }

        $object = ObjectModel::create([
            'external_id' => $data['id'],
            'title' => ($data['ad_title'] ?? "Объект") . ' ' . $data['id'],
            'description' => $data['mydescription'],
            'price_discount' => $data['price'],
            'h1' => '<h1>' . ($data['ad_title'] ?? 'Новое здание') . ' ' . $data['id'] . '</h1>',
            'seo_url' => Str::slug(($data['ad_title'] ?? 'Новое здание') . ' ' . $data['id']),
            'name' => ($data['ad_title'] ?? "Новое здание") . ' ' . $data['id'],
            'min_area' => $data['area_common'],
            'type_object' => $objectType,
            'price' => $data['price'],
            'price_per_metre' => $data['price_per_meter'],
            'user_id' => $userId,
//            'main_img_path' => $data['photos'][0]['medium_hash'] ?? null,
            'deal_type' => $data['action'],
            'short_term_rent' => $data['can_rent_day'] ? true : false,
            'publication_time' => $data['ad_date'],
            'address' => $data['short_address'],
            'house_number' => $data['house'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
        ])->id;

        $this->insertCustomFieldValues($values, $object, $data['realty_type']);

        return $object;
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
            $relativePath = '/' . $fileName;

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
                    'ContentType' => 'image/png'
                ]);

                if ($result) {
//                    $s3Url = $result['ObjectURL'];

                    ObjectGallery::create([
                        'image_path' => $relativePath,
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
        if ($data['realty_type'] == 'house' || $data['realty_type'] == 'land' || $data['realty_type'] == 'garage') {
            $realty_type = $data['realty_type'] == 'land' ? 'plot' : $data['realty_type'];
            $categoryId = Category::whereHas('type', function ($typeQuery) use ($realty_type) {
                $typeQuery->where('seo_url', $realty_type);
            })->inRandomOrder()->value('id');
        } else {
            $categoryId = isset($data['is_new_house'])
                ? Category::where('seo_url', $data['realty_type'])->first()->id
                : Category::where('seo_url', 'kvartira')->first()->id;
        }

        ObjectCategory::create([
            'object_id' => $objectId,
            'category_id' => $categoryId,
        ]);
    }

    private function getCountryId()
    {
        return Country::where('slug', 'russia')->first()->id;
    }

    private function insertCustomFieldValues($values, $objectId, $realty_type)
    {
        $customFields = CustomField::query()
            ->whereIn('slug', $this->slugs)
            ->get()
            ->keyBy('slug');

//        if ($realty_type == 'flat' || $realty_type == 'house') {
//            $furnishAnswer = CustomField::where('slug', CustomFieldSlugEnum::FURNISH->value)
//                ->when($realty_type == 'flat', function ($query) {
//                    $query->where('category_field_id', CategoryFieldTypeEnum::FLAT->value);
//                }, function ($query) {
//                    $query->where('category_field_id', CategoryFieldTypeEnum::HOUSE->value);
//                })
//                ->first();
//
//            $customFields->put('furnish', $furnishAnswer);
//        }

//        $customFields->put('water', $this->getCustomField(CustomFieldSlugEnum::WATER->value, $realty_type));
//        $customFields->put('sewerage', $this->getCustomField(CustomFieldSlugEnum::SEWERAGE->value, $realty_type));
//        $customFields->put('heating', $this->getCustomField(CustomFieldSlugEnum::HEATING->value, $realty_type));
//
//
//        if ($realty_type == 'garage'){
//            $customFields->put('square', $this->getCustomFieldGarage(CustomFieldSlugEnum::SQUARE->value));
//            $customFields->put('floors', $this->getCustomFieldGarage(CustomFieldSlugEnum::FLOORS->value));
//            $customFields->put('floor_flat', $this->getCustomFieldGarage(CustomFieldSlugEnum::FLOOR_FLAT->value));
//            $customFields->put('heating', $this->getCustomFieldGarage(CustomFieldSlugEnum::HEATING->value));
//            $customFields->put('flat_number', $this->getCustomFieldGarage(CustomFieldSlugEnum::FLAT_NUMBER->value));
//            $customFields->put('electricity', $this->getCustomFieldGarage(CustomFieldSlugEnum::ELECTRICITY->value));
//            $customFields->put('wall_material', $this->getCustomFieldGarage(CustomFieldSlugEnum::WALL_MATERIAL->value));
//        }



        foreach ($customFields as $slug => $customField) {
            if (array_key_exists($slug, $values)) {
                $answerNumber = $values[$slug];
                if (is_array($answerNumber)) {
                    $answerNumber = json_encode($answerNumber);
                }

                $customFieldAnswerId = null;
                if (!$customField->answers->isEmpty()) {
                    $customFieldAnswerId = CustomFieldAnswer::
                    where('custom_field_id', $customField->id)
                        ->where('external_answer_id', $answerNumber)
                        ->pluck('id')->first();
                }
                if (is_null($customFieldAnswerId)) {
                    $customFieldAnswerId = CustomFieldAnswer::
                    where('custom_field_id', $customField->id)
                        ->pluck('id')->first();
                }

                if (!is_null($values[$slug]) || $customFieldAnswerId) {
                    if (is_string($values[$slug])) {
                        $values[$slug] = '"' . $values[$slug] . '"';
                    }
                    CustomFieldValue::query()->updateOrCreate([
                        'custom_field_answer_id' => $customFieldAnswerId,
                        'custom_field_id' => $customField->id,
                        'value' => $customFieldAnswerId ? null : $values[$slug],
                        'instance_id' => $objectId,
                    ]);
                }
            }
        }
    }

    private function getRooms($rooms)
    {
        $roomMapping = [
            10 => 10,
            20 => 1,
            30 => 2,
            40 => 3,
            50 => 4,
            60 => 4,
            70 => 4,
            80 => 4,
            90 => 4,
            99 => 99
        ];

        return $roomMapping[$rooms] ?? null;
    }

    private function prepareObjectValues($data, $rooms)
    {
        $values = [

            'square_kitchen' => $data['area_kitchen'],
            'area_room' => $data['area_room'] ? array_sum(array_values(array_filter(explode('+', $data['area_room'])))) : null,
            'area_living' => $data['area_living'],
            'area_hallway' => $data['area_hallway'],
            'roof_height' => $data['roof_height'],
            'cadastral_num' => $data['cadastral_num'],
            'corpus' => $data['corpus'],
            'city_distance' => $data['city_distance'],
            'built_year' => $data['built_year'],
            'has_electricity' => $data['has_electricity'],
            'electricity_kw' => $data['electricity_kw'],
            'area_land' => $data['area_land'],
            'pool' => $data['pool'],
            'cadastral_num_land' => $data['cadastral_num_land'],
            'sauna' => $data['sauna'],
            'loggia_area' => $data['loggia_area'] ? array_sum(array_values(array_filter(explode('+', $data['loggia_area'])))) : null,
            'gaz' => $data['gaz'],
            'house_serial' => $data['house_serial'],
            'rent' => $data['rent'],
            'layout' => $data['layout'],
            'loggia_type' => $data['loggia_type'],
            'window_view' => $data['window_view'],
            'building_type' => $data['building_type'],
            'elevator' => $data['elevator'],
            'parking' => $data['parking'],
            'bathroom' => $data['bathroom'],
            'wall_material' => $data['wall_material'],
        ];

        if($data['realty_type'] == 'garage'){
            $values['floors_garage'] = $data['floors'];
            $values['floor_flat_garage'] = $data['floors_flat'];
            $values['square_garage'] = $data['area_common'];
            $values['heating_garage'] = $data['heating'];
            $values['flat_number_garage'] = $data['flat'];
            $values['electricity_garage'] = $data['electricity'];
            $values['floor_garage'] = $data['floor'];
            $values['garbage_chute_garage'] = $data['garbage_chute'];
        }elseif ($data['realty_type'] == 'land'){
            $values['road'] = $data['road'];
            $values['water_plot'] = $data['water'];
            $values['sewerage_plot'] = $data['sewerage'];
            $values['heating_plot'] = $data['heating'];
        }
        else{
            $values['floor'] = $data['floor'];
            $values['floors'] = $data['floors'];
            $values['floor_flat'] = $data['floors_flat'];
            $values['square'] = $data['area_common'];
            $values['heating'] = $data['heating'];
            $values['flat_number'] = $data['flat'];
            $values['electricity'] = $data['electricity'];
            $values['road_yard'] = $data['road'];
            $values['water'] = $data['water'];
            $values['sewerage'] = $data['sewerage'];
            $values['garbage_chute'] = $data['garbage_chute'];
        }

        if ($data['realty_type'] == 'house' || $data['realty_type'] == 'flat') {
            if($data['realty_type'] == 'house'){
                $values['furnish_house'] = $data['furnish'];
            }else{
                $values['furnish'] = $data['furnish'];
            }

        }

        if (!is_null($rooms)) {
            $values['rooms'] = $rooms;
        }

        $values = array_filter($values, function ($value) {
            return !is_null($value) && $value != false;
        });

        return $values;
    }

    function getCustomField($slug, $realty_type)
    {
        return CustomField::where('slug', $slug)
            ->when($realty_type == 'land', function ($query) {
                $query->where('category_field_id', CategoryFieldTypeEnum::PLOT->value);
            }, function ($query) {
                $query->where('category_field_id', CategoryFieldTypeEnum::COMMUNICATION->value);
            })->first();
    }

    function getCustomFieldGarage($slug)
    {
        return CustomField::where('slug', $slug)->first();
    }


}
