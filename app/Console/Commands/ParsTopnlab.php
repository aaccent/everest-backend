<?php

namespace App\Console\Commands;

use App\Modules\Account\Models\User;
use App\Modules\Catalog\Enums\ObjectStatusEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
use App\Modules\Catalog\Scopes\ActiveObjectStatusScope;
use App\Modules\Filter\Models\CustomField\CustomField;
use App\Modules\Filter\Models\CustomField\CustomFieldAnswer;
use App\Modules\Filter\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Location\Models\Area\Area;
use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use App\Modules\Logger\Dto\Info\TelegramInfo;
use App\Modules\Logger\Helpers\LoggerHelper;
use App\Modules\Tool\Enum\Filter\CategoryFieldTypeEnum;
use Aws\S3\S3Client;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Modules\Tool\Enum\Filter\CustomFieldSlugEnum;
use Illuminate\Support\Facades\Artisan;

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

    private int $countAddedObject = 0;

    public function handle()
    {


        Artisan::call('optimize:clear');
        $artisanOutput = Artisan::output();
        $this->sendTelegram($artisanOutput);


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

        $this->sendTelegram("Начало работы парсера " . Carbon::now()->toDateTimeString());

        try {
            $this->initializeDatabase();

            $response = $this->fetchIds();

            if ($response->successful()) {
                $ids = $response->json();
                foreach ($ids as $id) {
                    $this->processId($id, $processedIds);
                }
            }

            if ($response->failed()) {
                $this->error('Failed to fetch IDs.');
            }

        } catch (\Exception $e) {
            $message = Carbon::now()->toDateTimeString() . " " . $e->getMessage();

            $this->sendTelegram("Ошибка при работе парсера " . "```\n $message \n```", __CLASS__ . "@" . __FUNCTION__);
            $this->sendTelegram("ID объекта " . "```\n $id \n```");

            $this->error('Transaction failed. Error: ' . $e->getMessage());
            throw $e;
        }
        $this->sendTelegram("Добавленно " . $this->countAddedObject);
        $this->sendTelegram("Завершение работы парсера " . Carbon::now()->toDateTimeString());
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
//            ['name' => 'Коммерция', 'seo_title' => 'Коммерция', 'seo_url' => 'commercial'],
        ];

        foreach ($types as $type) {
            Type::query()->updateOrInsert(['seo_url' => $type['seo_url']], $type);
        }

        $realtyTypeMap = [
            'flat' => ['Квартиры', 1],
            'penthouses' => ['Пентхаусы', 1],
            'complexes' => ['Жилые комплексы', 1],
            'kvartira' => ['Квартиры', 2],
            'room' => ['Комнатаы', 2],
            'commercial' => ['Коммерция', 2],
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

    private function processId($id, &$processedIds): void
    {
        $this->info("Fetching details for ID: $id");
        $detailsResponse = $this->fetchDetails($id);
        if ($detailsResponse != null) {
            if ($detailsResponse->successful()) {
                $details = $detailsResponse->json();
                foreach ($details as $id => $data) {
                    if (isset($data['in_ad']) && (boolean)$data['in_ad'] === true) {
                        $this->info("Processing object ID: $id");

                        $this->processObject($data, $processedIds);

                        continue;
                    }
                    if ($this->isObjectExist($id)) {
                        $this->setObjectStatus($id,ObjectStatusEnum::HIDDEN);
                    }

                    $this->info("Object ID $id is not in ad and will be skipped.");
                }

            }
        } else {
            $this->error('Status: Object doesnt exist');
            $this->error('Failed to fetch details for ID: ' . $id);


            if ($this->isObjectExist($id)) {
                $this->setObjectStatus($id, ObjectStatusEnum::HIDDEN);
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
            $message = Carbon::now()->toDateTimeString() . " " . $e->getMessage();
            $this->sendTelegram("Ошибки при подключенииgit branch к CRM " . "```\n $message \n```", __CLASS__ . "@" . __FUNCTION__);
            $this->sendTelegram("ID объекта " . $id . "``` \n```");
            return null;
        }
    }

    private function processObject($data, &$processedIds): void
    {
        $existingObject = $this->isObjectExist($data['id']);

        if ($existingObject) {

            if($this->isObjectHiddenExist($data['id'])){
                $this->setObjectStatus($data['id'], ObjectStatusEnum::SHOW);
            }

            $this->info("Object with external_id {$data['id']} already exists. Skipping...");

            return;
        }

        DB::beginTransaction();
        try {
            $userId = $this->updateOrInsertUser($data['user']);

            $objectId = $this->insertObject($data, $userId);

            $this->insertPhotos($data['photos'], $objectId);

            $countryId = Country::query()->where('slug', 'russia')->first()->id;

            $this->updateOrInsertCity($data, $countryId);

            $this->insertObjectCategory($data, $objectId);

            $processedIds[] = $objectId;
            $this->countAddedObject++;
            DB::commit();

            return;
        } catch (Exception $exception) {
            DB::rollBack();
            $this->sendTelegram($exception->getMessage());
            $this->sendTelegram("ID объекта " . $data['id'] . "``` \n```");

            $this->error($exception->getMessage());
        }
    }

    private function updateOrInsertUser($userData)
    {
        $user = User::query()->updateOrCreate(
            ['email' => $userData['email']],
            [
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make(fake()->password),
            ]
        );

        return $user->id;
    }

    private function insertObject($data, $userId): int
    {
        $rooms = $this->getRooms($data['rooms']);

        $values = $this->prepareObjectValues($data, $rooms);

        $objectType = match (true) {
            in_array($data['realty_type'], ['house', 'land', 'garage']) => match ($data['realty_type']) {
                'house' => ObjectTypeEnum::HOUSE->value,
                'land' => ObjectTypeEnum::PLOT->value,
                'garage' => ObjectTypeEnum::GARAGE->value,
            },
            $data['is_new_house'] === true => ObjectTypeEnum::NEW_BUILDING->value,
            default => ObjectTypeEnum::SECONDARY->value,
        };

        $object = ObjectModel::query()->create([
            'external_id' => $data['id'],
            'title' => ($data['ad_title'] ?? "Объект") . ' ' . $data['id'],
            'description' => $data['mydescription'],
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
            'region' => env('AWS_DEFAULT_REGION', 'ru-1'),
            'credentials' => [
                'key' => env('AWS_ACCESS_KEY_ID', 'XR1363AWVPAG1L9PXVUI'),
                'secret' => env('AWS_SECRET_ACCESS_KEY', 'gGPMdLfNjQTEi943ams4g2D0gzo8vRt0LgCJVvCv'),
            ],
            'endpoint' => env('AWS_ENDPOINT', 'https://s3.timeweb.cloud'),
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
                    'Bucket' => env('AWS_BUCKET', 'fb44783f-30bdf004-1e8f-46bd-afb2-46a7438396c0'),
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
                    $this->sendTelegram("Failed to upload file from URL: " . $photoUrl . " to S3 path: " . $fileName);
                }
            } catch (\Exception $e) {
                $message = $e->getMessage();

                $this->sendTelegram("```\n $message \n```", __CLASS__ . "@" . __FUNCTION__);

                Log::error($e->getMessage());
            }
        }

    }

    private function updateOrInsertCity($data, int $countryId): void
    {
        $cityName = $data['city_name'] ?? "Неизвестный город";
        $slug = Str::slug($cityName, '-') ?: 'unknown-city-' . Str::random(32);

        $city = City::query()->updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $cityName,
                'slug' => $slug,
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'country_id' => $countryId,
            ]
        );

        Area::query()->updateOrCreate([
            'name' => $cityName,
            'city_id' => $city->id,
        ]);
    }

    private function insertObjectCategory($data, $objectId)
    {

        if ($data['realty_type'] == 'house' || $data['realty_type'] == 'land' || $data['realty_type'] == 'garage') {
            $realty_type = $data['realty_type'] == 'land' ? 'plot' : $data['realty_type'];

            $getTypeKey = match ($data['realty_type']) {
                'garage' => 'garage_type',
                'land' => 'type_land',
                'house' => 'house_type',
            };

            $ExternalCategoryId = $data[$getTypeKey];
            $categoryId = Category::whereHas('type', function ($typeQuery) use ($realty_type) {
                $typeQuery->where('seo_url', $realty_type);
            })->where('external_category_id', $ExternalCategoryId)->value('id');

        } else {

            if ($data['realty_type'] == 'commerce') {
                $categoryId = Category::where('seo_url', 'commercial')->first()->id;
            } else {
                $categoryId = $data['is_new_house']
                    ? Category::where('seo_url', $data['realty_type'])->first()->id
                    : Category::where('seo_url', 'kvartira')->first()->id;
            }
        }

        ObjectCategory::create([
            'object_id' => $objectId,
            'category_id' => $categoryId,
        ]);
    }

    private function insertCustomFieldValues($values, $objectId, $realty_type): void
    {
        $customFields = CustomField::query()
            ->whereIn('slug', $this->slugs)
            ->get()
            ->keyBy('slug');

        foreach ($customFields as $slug => $customField) {
            if (!array_key_exists($slug, $values)) continue;

            $answerNumber = $values[$slug];

            if (is_array($answerNumber)) {
                $answerNumber = json_encode($answerNumber);
            }

            $customFieldAnswerId = null;

            if (!$customField->answers->isEmpty()) {
                $customFieldAnswerId = CustomFieldAnswer::query()
                    ->where('custom_field_id', $customField->id)
                    ->where('external_answer_id', $answerNumber)
                    ->pluck('id')
                    ->first();
            }

            if (is_null($customFieldAnswerId)) {
                $customFieldAnswerId = CustomFieldAnswer::query()
                    ->where('custom_field_id', $customField->id)
                    ->pluck('id')
                    ->first();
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

    private function getRooms($rooms): ?int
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
            'city_distance' => floatval($data['city_distance']),
            'built_year' => (int)$data['built_year'],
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
            'entrance' => $data['entrance_type'],
            'realty_class' => $data['realty_class'],
        ];


        // TODO перепроверить работает лм так
        $additionalValues = match ($data['realty_type']) {
            'garage' => [
                'floors_garage' => $data['floors'] ?? null,
                'floor_flat_garage' => $data['floors_flat'] ?? null,
                'square_garage' => $data['area_common'] ?? null,
                'heating_garage' => $data['heating'] ?? null,
                'flat_number_garage' => $data['flat'] ?? null,
                'electricity_garage' => $data['electricity'] ?? null,
                'floor_garage' => $data['floor'] ?? null,
                'garbage_chute_garage' => $data['garbage_chute'] ?? null,
            ],
            'land' => [
                'road' => $data['road'] ?? null,
                'water_plot' => $data['water'] ?? null,
                'sewerage_plot' => $data['sewerage'] ?? null,
                'heating_plot' => $data['heating'] ?? null,
            ],
            default => [
                'floor' => $data['floor'] ?? null,
                'floors' => $data['floors'] ?? null,
                'floor_flat' => $data['floors_flat'] ?? null,
                'square' => $data['area_common'] ?? null,
                'heating' => $data['heating'] ?? null,
                'flat_number' => $data['flat'] ?? null,
                'electricity' => $data['electricity'] ?? null,
                'road_yard' => $data['road'] ?? null,
                'water' => $data['water'] ?? null,
                'sewerage' => $data['sewerage'] ?? null,
                'garbage_chute' => $data['garbage_chute'] ?? null,
            ],
        };

        $values += $additionalValues;

        if (in_array($data['realty_type'], ['house', 'flat'], true)) {
            $values += $data['realty_type'] === 'house'
                ? ['furnish_house' => $data['furnish'] ?? null]
                : ['furnish' => $data['furnish'] ?? null];
        }

        if (!is_null($rooms)) {
            $values['rooms'] = $rooms;
        }

        $values = array_filter($values, static fn($value) => !is_null($value) && $value !== false);

        return $values;
    }

    private function isObjectExist($externalId): bool
    {
        return ObjectModel::query()
            ->where('external_id', $externalId)
            ->withoutGlobalScope(ActiveObjectStatusScope::class)
            ->exists();
    }

    private function setObjectStatus($externalId, ObjectStatusEnum $objectStatusEnum): void
    {

        $object = $this->isObjectExist($externalId);

        if (!$object) {
            return;
        }

        ObjectModel::query()->where('external_id', $externalId)->
        withoutGlobalScope(ActiveObjectStatusScope::class)
            ->update(['status' => $objectStatusEnum]);

    }

    private function sendTelegram(string $message, string $class = null): void
    {
        $message = !is_null($class) ? $class . "\n" . $message : $message;
        LoggerHelper::log(
            new TelegramInfo(
                message: $message,
            )
        );
    }

    private function isObjectHiddenExist($externalId): bool
    {
        return ObjectModel::query()
            ->where('external_id', $externalId)
            ->where('status', ObjectStatusEnum::HIDDEN)
            ->withoutGlobalScope(ActiveObjectStatusScope::class)
            ->exists();
    }
}
