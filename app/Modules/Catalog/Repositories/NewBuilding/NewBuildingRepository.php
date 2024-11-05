<?php

namespace App\Modules\Catalog\Repositories\NewBuilding;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailBuildingProgressDateDto;
use App\Modules\Catalog\Dto\NewBuilding\GroupedObjectDTO;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingBuildingProgressDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingLayoutDto;
use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeDto;
use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeToMainDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingBuildingProgress;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\TypeOfLayout\TypeOfLayout;
use App\Modules\Tool\Dto\Banner\NewBuildingBannerDto;
use App\Modules\Tool\Dto\DocumentDto\DocumentDto;
use App\Modules\Tool\Dto\TagDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Models\CategoryFields\CategoryField;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomField\CustomFieldAnswer;
use App\Modules\Tool\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Tool\Models\DocumentationProject\DocumentationProject;
use App\Modules\Tool\Models\Tag\ObjectTag;
use App\Modules\Tool\Models\Tag\Tag;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Carbon\Carbon;

class NewBuildingRepository implements NewBuildingRepositoryContract
{
    /**
     * @return array<NewBuildingDto>
     */
    public function getToMainPage(): array
    {
        $newBuildingTable = (new NewBuilding)->getTable();

        return NewBuilding::query()
            ->select([
                "$newBuildingTable.*",
            ])
            ->where('on_home_page', true)
            ->limit(5)
            ->orderByDesc('id')
            ->get()
            ->map(function (NewBuilding $newBuilding) {
                return new NewBuildingLayoutDto(
                    id: $newBuilding->id,
                    name: $newBuilding->name,
                    code: $newBuilding->code,
                    main_img: $newBuilding->main_img,
                    description: $newBuilding->description,
                    developer_logo: $newBuilding->developer_logo,
                    presentation_link: $newBuilding->presentation_link,
                    objects: $newBuilding->objects->map(function (ObjectModel $object) use ($newBuilding) {
                        $newBuildingListTable = (new NewBuildingList())->getTable();
                        $objectTable = (new ObjectModel())->getTable();
                        $newBuildingTable = (new NewBuilding())->getTable();
                        $customFieldValueTable = (new CustomFieldValue())->getTable();
                        $customFieldAnswerTable = (new CustomFieldAnswer())->getTable();
                        $typeOfLayoutTable = (new TypeOfLayout())->getTable();

                        $query = ObjectModel::query()
                            ->select([
                                "$typeOfLayoutTable.id as type_of_layout_id",

                                "room_cf_answer.answer as room_value",
                                "room_cf_answer.custom_field_id as room_value_custom_field_id",

                                DB::raw("MIN(CAST(square_cf_value.value AS NUMERIC)) as object_square_value"),
                                DB::raw("MIN($objectTable.price) as object_min_price"),
                            ])
                            ->where("$newBuildingTable.code", $newBuilding->code)
                            ->join($newBuildingListTable, "$newBuildingListTable.object_id", '=', "$objectTable.id")
                            ->join($newBuildingTable, "$newBuildingTable.id", '=', "$newBuildingListTable.new_building_id")
                            ->join($typeOfLayoutTable, "$typeOfLayoutTable.id", '=', "$objectTable.type_of_layout_id")
                            ->leftJoin($customFieldValueTable . ' as room_cf_value', function ($join) use ($objectTable) {
                                $join->on('room_cf_value.instance_id', '=', "$objectTable.id")
                                    ->whereExists(function ($query) {
                                        $query->select(DB::raw(1))
                                            ->from('tool.custom_fields as room_cf')
                                            ->whereRaw('room_cf.id = room_cf_value.custom_field_id')
                                            ->where('room_cf.slug', '=', 'room');
                                    });
                            })
                            ->leftJoin($customFieldAnswerTable . ' as room_cf_answer', 'room_cf_answer.id', '=', 'room_cf_value.custom_field_answer_id')
                            ->leftJoin($customFieldValueTable . ' as square_cf_value', function ($join) use ($objectTable) {
                                $join->on('square_cf_value.instance_id', '=', "$objectTable.id")
                                    ->whereExists(function ($query) {
                                        $query->select(DB::raw(1))
                                            ->from('tool.custom_fields as square_cf')
                                            ->whereRaw('square_cf.id = square_cf_value.custom_field_id')
                                            ->where('square_cf.slug', '=', 'square');
                                    });
                            })
                            ->groupBy([
                                "$typeOfLayoutTable.id",
                                "$typeOfLayoutTable.name",
                                "$typeOfLayoutTable.layout_path",
                                "room_cf_answer.answer",
                                "room_cf_answer.custom_field_id",
                            ])
                        ->orderBy('object_square_value');

                        $test = $query->get();

                        return $test->map(function ($object) {
                            return new GroupBylLayoutTypeToMainDto(
                                id: $object->type_of_layout_id,
                                name: "{$object->room_value} комнатная",
                                minArea: $object->object_square_value,
                                minPrice: $object->object_min_price,
                            );
                        })->toArray();
                    })->toArray(),
                    tags: $newBuilding->tags->map(function (ObjectTag $objectTag) {
                        return new TagDto(
                            id: $objectTag->tag->id,
                            name: $objectTag->tag->name,
                        );
                    })->toArray(),
                    latitude: $newBuilding->latitude,
                    longitude: $newBuilding->longitude,
                    minPrice: $newBuilding->min_price
                );
            })
            ->toArray();
    }

    private function getComplexName(): ?string
    {
        return $this->newBuildings->first()?->name;
    }

    public function getById(int $newBuildingId): NewBuildingDto
    {
        $newBuilding = NewBuilding::query()
            ->where('id', '=', $newBuildingId)
            ->first();

        if (is_null($newBuilding)) {
            throw new NotFoundHttpException();
        }

        return $newBuilding->toDto();
    }

    public function getByCode(string $code): NewBuildingDto
    {
        $newBuilding = NewBuilding::query()
            ->where('code', '=', $code)
            ->first();

        if (is_null($newBuilding)) {
            throw new NotFoundHttpException();
        }

        return $newBuilding->toDto();
    }

    /**
     * Get objects by new building ID
     *
     * @param int $newBuildingId
     * @return array
     */
    public function getObjectsByNewBuildingId(int $newBuildingId): array
    {
        $objects = NewBuildingList::query()
            ->where('new_building_id', $newBuildingId)
            ->with('object.gallery')
            ->get()
            ->pluck('object');

        $groupedByHouseNumber = $objects->groupBy('house_number');

        return $groupedByHouseNumber->map(function ($group) {
            return new GroupedObjectDTO(
                objects: $group->map(function ($object) {
                    return [
                        'id' => $object->id,
                        'title' => $object->title,
                        'h1' => $object->h1,
                        'seoUrl' => $object->seo_url,
                        'name' => $object->name,
                        'min_area' => $object->min_area,
                        'description' => $object->description,
                        'price' => $object->price,
                        'price_discount' => $object->price_discount,
                        'type_object' => $object->type_object,
                        'main_img_path' => $object->main_img_path,
                        'deal_type' => $object->deal_type,
                        'house_number' => $object->house_number,
                        'section' => $object->section,
                        'gallery' => $object->gallery->map(function ($image) {
                            return !is_null($image->image_path) ? Storage::disk('s3')->url($image->image_path) : null;
                        })->toArray(),
                    ];
                })->toArray()
            );
        })->toArray();
    }

    public function newBuildingsObjects(array $ids): array
    {
        return NewBuilding::query()
            ->whereIn('category_id', $ids)
            ->get()
            ->pluck('id')
            ->toArray();
    }

    public function getNewBuildingObjectIds(int $newBuildingId): array
    {
        return NewBuildingList::query()
            ->where('new_building_id', $newBuildingId)
            ->pluck('object_id')
            ->toArray();
    }

    public function getComplexCharacteristics(int $complexId): array
    {
        return CategoryField::query()
            ->withWhereHas('fields.customFieldValues', function ($query) use ($complexId) {
                $query->where('instance_id', $complexId);
            })
            ->withWhereHas('fields', function ($query) {
                $query->where('instance_type', CustomFieldInstanceEnum::COMPLEX)
                    ->where('is_rent', false)
                    ->withWhereHas('customFieldsTypeObjects', function ($query) {
                        $query->where('type_id', ObjectTypeEnum::NEW_BUILDING->value);
                    });
            })
            ->get()
            ->map(function (CategoryField $categoryField){
                return [
                    'name' => $categoryField->name,
                    'value' => $categoryField->fields->flatMap(function (CustomField $customField) {
                        return $customField->customFieldValues
                            ->map(function (CustomFieldValue $customFieldValue) {
                                $value = $customFieldValue->value;

                                if (is_null($customFieldValue->value)) {
                                    if (!is_null($customFieldValue->answer)) {
                                        $value = $customFieldValue->answer->answer;
                                    } else {
                                        Log::warning("Объект answer отсутствует для значения кастомного поля с ID: {$customFieldValue->id}");
                                    }
                                }

                                return [
                                    'id' => $customFieldValue->id,
                                    'name' => $customFieldValue->customField?->name,
                                    'value' => $value,
                                ];
                            });
                    })->toArray(),
                ];
            })->toArray();
    }

    public function getToBannerCatalogPage(): array
    {
        $newBuildings = NewBuilding::query()
            ->where('on_home_page', true)
            ->limit(5)
            ->with(['objects.customFieldsValues' => function ($query) {
                $query->whereHas('customField', function ($q) {
                    $q->where('slug', 'square');
                })->orderBy('value');
            }])
            ->orderByDesc('id')
            ->get();

        return $newBuildings->map(function (NewBuilding $newBuilding) {
            return new NewBuildingBannerDto(
                id: $newBuilding->id,
                name: $newBuilding->name,
                code: $newBuilding->code,
                main_img: $newBuilding->main_img,
                address: $newBuilding->address,
                description: $newBuilding->description,
                developer_logo: $newBuilding->developer_logo,
                presentation_link: $newBuilding->presentation_link,
                minPrice: $newBuilding->min_price,
            );
        })->toArray();
    }

    /**
     * @param float $latitude
     * @param float $longitude
     * @param int $radius
     * @return array|NewBuildingDto[]
     */
    public function getComplexBuildingsWithinDistance(float $latitude, float $longitude, int $radius): array
    {
        return NewBuilding::query()
            ->select('new_buildings.*')
            ->selectRaw("
    (6371 * acos(
        cos(radians(?)) *
        cos(radians(latitude)) *
        cos(radians(longitude) - radians(?)) +
        sin(radians(?)) *
        sin(radians(latitude))
    )) AS distance", [$latitude, $longitude, $latitude])
            ->whereRaw("
    (6371 * acos(
        cos(radians(?)) *
        cos(radians(latitude)) *
        cos(radians(longitude) - radians(?)) +
        sin(radians(?)) *
        sin(radians(latitude))
    )) < ?", [$latitude, $longitude, $latitude, $radius])
            ->whereRaw('latitude != ? AND longitude != ?', [$latitude, $longitude])
            ->with(['objects' => function ($query) {
                $query->with(['customFieldsValues' => function ($query) {
                    $query->whereHas('customField', function ($q) {
                        $q->where('slug', 'square');
                    })->orderByRaw('CAST(value->>0 AS NUMERIC) ASC');
                }]);
            }])
            ->orderBy('distance')
            ->get()
            ->map(function (NewBuilding $newBuilding) {
                return new NewBuildingDto(
                    id: $newBuilding->id,
                    name: $newBuilding->name,
                    code: $newBuilding->code,
                    main_img: $newBuilding->main_img,
                    description: $newBuilding->description,
                    developer_logo: $newBuilding->developer_logo,
                    presentation_link: $newBuilding->presentation_link,
                    objects: $newBuilding->objects->map(function (ObjectModel $object) {
                        return new ObjectDto(
                            id: $object->id,
                            name: $object->title,
                            seoUrl: $object->seo_url,
                            minArea: $object->customFieldsValues?->first()->value,
                            typeObject: $object->type_object,
                            category: $objectModel->categories->first()?->seo_url ?? '',
                            description: $object->description,
                            price: $object->price,
                            priceDiscount: $object->price_discount,
                            h1: $object->h1,
                            userId: $object->user_id,
                            mainImagePath: $object->main_img_path,
                            publicationTime: $object->publication_time,
                            latitude: $object->latitude,
                            longitude: $object->longitude,
                        );
                    })->toArray(),
                    tags: $newBuilding->tags->map(function (ObjectTag $objectTag) {
                        return new TagDto(
                            id: $objectTag->tag->id,
                            name: $objectTag->tag->name,
                        );
                    })->toArray(),
                    latitude: $newBuilding->latitude,
                    longitude: $newBuilding->longitude,
                    minPrice: $newBuilding->min_price,
                );
            })
            ->toArray();
    }

    /**
     * Fetch documents by new building code.
     *
     * @param string $complexCode
     * @return array<DocumentDto>
     */
    public function getDocumentsByComplexCode(string $complexCode): array
    {
        $newBuilding = $this->getByCode($complexCode);

        return $this->getDocumentsByNewBuildingId($newBuilding->id);
    }

    /**
     * Fetch documents by New Building ID
     *
     * @param int $newBuildingId
     * @return array<DocumentDto>
     */
    public function getDocumentsByNewBuildingId(int $newBuildingId): array
    {
        $documents = DocumentationProject::query()
            ->where('new_building_id', $newBuildingId)
            ->get();

        return $documents->map(function ($document) {
            return new DocumentDto(
                id: $document->id,
                title: $document->title,
                size: $document->size,
                format: $document->format,
                filePath: $document->file_path
            );
        })->toArray();
    }

    /**
     * @param int $newBuildingId
     * @param Carbon $dateFrom
     * @param Carbon $dateTo
     * @return NewBuildingBuildingProgressDto[]
     */
    public function getNewBuildingComplexDetailBuildingProgress(int $newBuildingId, Carbon $dateFrom, Carbon $dateTo): array
    {
        return NewBuildingBuildingProgress::query()
            ->where('new_building_id', $newBuildingId)
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->get()
            ->map(function (NewBuildingBuildingProgress $buildingBuildingProgress) {
                return new NewBuildingBuildingProgressDto(
                    imagePath: $buildingBuildingProgress->image_path,
                    date: $buildingBuildingProgress->date,
                );
            })
            ->toArray();
    }

    public function getNewBuildingComplexDetailBuildingProgressDate(int $newBuildingId): GetNewBuildingComplexDetailBuildingProgressDateDto
    {
        $result = NewBuildingBuildingProgress::query()
            ->selectRaw("MIN(date) as min_date, MAX(date) as max_date")
            ->where('new_building_id', $newBuildingId)
            ->first();

        return new GetNewBuildingComplexDetailBuildingProgressDateDto(
            dateFrom: Carbon::parse($result->min_date),
            dateTo: Carbon::parse($result->max_date),
        );
    }

}
