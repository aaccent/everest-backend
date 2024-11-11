<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailObjectsDto;
use App\Modules\Catalog\Dto\Object\GetObjectsByNewBuildingIdByOrderDto;
use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeDto;
use App\Modules\Catalog\Dto\Object\ObjectDetailDto;
use App\Modules\Catalog\Dto\Object\ObjectGalleryDto;
use App\Modules\Catalog\Dto\Object\SimmilarObjectDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use Illuminate\Support\Facades\Log;
use App\Modules\Catalog\Enums\ObjectSortEnum;
use App\Modules\Catalog\Helpers\CategoryHelper;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
use App\Modules\Catalog\Models\TypeOfLayout\TypeOfLayout;
use App\Modules\Location\Dto\LocationObjectDto;
use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Dto\TagDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Models\CategoryFields\CategoryField;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomField\CustomFieldAnswer;
use App\Modules\Tool\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Tool\Models\Tag\ObjectTag;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class ObjectRepository implements ObjectRepositoryContract
{
    /**
     * @param array<int> $ids
     * @param int $page
     * @param int $perPage
     * @param LocationObjectDto|null $locationObjectDto
     * @param string|null $complexSeo
     * @param int|null $typeOfLayoutId
     * @return LengthAwarePaginator
     */
    public function getByIds(
        array              $ids,
        int                $page,
        int                $perPage,
        ?LocationObjectDto $locationObjectDto = null,
        ?string            $complexSeo = null,
        ?int               $typeOfLayoutId = null,
        ?ObjectTypeEnum    $objectType = null

    ): LengthAwarePaginator
    {
        $newBuildingListTable = (new NewBuildingList())->getTable();
        $objectTable = (new ObjectModel())->getTable();
        $newBuildingTable = (new NewBuilding())->getTable();

        $query = ObjectModel::query()
            ->select([
                $objectTable . '.*',
            ])
            ->whereIn("$objectTable.id", $ids)
            ->with(['categories'])
            ->when(!is_null($objectType), function ($query) use($objectType){
                $query->where('type_object', $objectType->value);
            })
            ->when(!is_null($locationObjectDto), function ($query) use ($locationObjectDto) {
                $query->selectRaw("
                *,
                (6371 * acos(cos(radians(?))
                * cos(radians(latitude))
                * cos(radians(longitude) - radians(?))
                + sin(radians(?))
                * sin(radians(latitude)))) AS distance",
                    [$locationObjectDto->latitude, $locationObjectDto->longitude, $locationObjectDto->latitude]
                )
                    ->whereRaw("(6371 * acos(cos(radians(?))
                * cos(radians(latitude))
                * cos(radians(longitude) - radians(?))
                + sin(radians(?))
                * sin(radians(latitude)))) < ?",
                        [$locationObjectDto->latitude, $locationObjectDto->longitude, $locationObjectDto->latitude, $locationObjectDto->radius]
                    );
            })
            ->when($typeOfLayoutId, function ($query) use ($typeOfLayoutId, $objectTable) {
                $query->where("$objectTable.type_of_layout_id", $typeOfLayoutId);
            })
            ->when($complexSeo, function ($query) use ($complexSeo, $newBuildingListTable, $newBuildingTable, $objectTable) {
                $query->join($newBuildingListTable, "$newBuildingListTable.object_id", '=', "$objectTable.id")
                    ->join($newBuildingTable, "$newBuildingTable.id", '=', "$newBuildingListTable.new_building_id")
                    ->where("$newBuildingTable.code", $complexSeo);
            });


        $objectsCount = $query->count();

        $objects = $query->forPage($page, $perPage)->get();

        $objectCollection = $objects->map(function (ObjectModel $objectModel) {
            return new ObjectDto(
                id: $objectModel->id,
                name: $objectModel->title,
                seoUrl: $objectModel->seo_url,
                minArea: $objectModel->min_area,
                typeObject: $objectModel->type_object,
                category: $objectModel->categories->first()?->seo_url ?? '',
                description: $objectModel->description,
                price: $objectModel->price,
                priceDiscount: $objectModel->price_discount,
                h1: $objectModel->h1,
                userId: $objectModel->user_id,
                mainImagePath: $objectModel->main_img_path,
                publicationTime: $objectModel->publication_time,
                tags: $objectModel->tags->map(function (ObjectTag $objectTag) {
                    return new TagDto(
                        id: $objectTag->tag->id,
                        name: $objectTag->tag->name,
                    );
                })->toArray(),
                latitude: $objectModel->latitude,
                longitude: $objectModel->longitude,
                complexName: $objectModel->getComplexName(),
            );
        });

        return new LengthAwarePaginator(
            items: $objectCollection,
            total: $objectsCount,
            perPage: $perPage,
            currentPage: $page
        );
    }

//    public function getObjectsWithMinPrice(array $objectIds, int $limit = 5): array
//    {
//        return ObjectModel::query()
//            ->whereIn('id', $objectIds)
//            ->orderBy('price', 'asc')
//            ->limit($limit)
//            ->get()
//            ->toArray();
//    }

    /**
     * @return array<ObjectDto>
     */
    public function getNewObjects(): array
    {
        return ObjectModel::query()
            ->where('on_home_page', true)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function (ObjectModel $objectModel) {
                return $objectModel->toDto();
            })
            ->toArray();
    }

    public function getObjectBySeoUrl(string $seoUrl): ObjectDetailDto
    {
        $object = ObjectModel::query()
            ->where('seo_url', $seoUrl)
            ->first();

        return new ObjectDetailDto(
            id: $object->id,
            h1: $object->h1,
            name: $object->name,
            description: $object->description,
            mainImagePath: $object->main_img_path,
            address: $object->address,
            text: $object->text,
            publicationTime: $object->publication_time,
            priceForMeter: $object->price,
            price: $object->price,
            gallery: $object->gallery->map(function ($image) {
                return !is_null($image->image_path) ? Storage::disk('s3')->url($image->image_path) : null;
            })->toArray()
        );
    }

    public function getByCode(string $code): ObjectDto
    {
        $object = ObjectModel::query()
            ->where('seo_url', $code)
            ->with(['categories'])
            ->first();

        return $object->toDto();
    }

    /**
     * @param int $objectId
     * @return ObjectGalleryDto[]
     */
    public function getObjectGalleryByObjectId(int $objectId): array
    {
        return ObjectGallery::query()
            ->where('object_id', $objectId)
            ->get()
            ->map(function (ObjectGallery $gallery) {
                return new ObjectGalleryDto(
                    imagePath: $gallery->image_path,
                    objectId: $gallery->object_id
                );
            })
            ->toArray();

    }

    public function getCharacteristics(int $objectId, int $typeId): array
    {
        return CategoryField::query()
            ->withWhereHas('fields.customFieldValues', function ($query) use ($objectId) {
                $query->where('instance_id', $objectId);
            })
            ->withWhereHas('fields', function ($query) use ($typeId) {
                $query->where('instance_type', CustomFieldInstanceEnum::OBJECT)
                    ->where('is_rent', false)
                    ->withWhereHas('customFieldsTypeObjects', function ($query) use ($typeId) {
                        $query->where('type_id', $typeId);
                    });
            })
            ->get()
            ->map(function (CategoryField $categoryField) use ($objectId) {
                return [
                    'name' => $categoryField->name,
                    'characteristics' => $categoryField->fields->flatMap(function (CustomField $customField) use ($objectId) {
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


    public function getObjectsBySimilar(string $objectSeo, string $typeSimilar): array
    {
        $rangePercentage = 0.1;
        $object = ObjectModel::query()
            ->where('seo_url', $objectSeo)
            ->first();
        if (is_null($object)) {
            throw  new ModelNotFoundException;
        }

        $minValue = $object->$typeSimilar - ($object->$typeSimilar * $rangePercentage);
        $maxValue = $object->$typeSimilar + ($object->$typeSimilar * $rangePercentage);
        $similarObjects = ObjectModel::query()
            ->where('id', '!=', $object->id)
            ->whereBetween($typeSimilar, [$minValue, $maxValue])
            ->take(5)
            ->get();

        return $similarObjects->map(function (ObjectModel $similarObject) {
            $type = Type::where('id', $similarObject->type_object)->first();
            $category = CategoryHelper::getCategoryByObjectId($similarObject->id);
            return new SimmilarObjectDto(
                id: $similarObject->id,
                h1: $similarObject->h1,
                name: $similarObject->name,
                seoUrl: $similarObject->seo_url,
                type: $type->seo_url,
                category: $category,
                description: $similarObject->description,
                address: $similarObject->address,
                text: $similarObject->text,
                publicationTime: $similarObject->publication_time,
                priceForMeter: $similarObject->price_per_metre ?? 1.2,
                price: $similarObject->price,
                tags: $similarObject->tags->map(function (ObjectTag $objectTag) {
                    return new TagDto(
                        id: $objectTag->tag->id,
                        name: $objectTag->tag->name,
                    );
                })->toArray(),
            );
        })->toArray();
    }

    /**
     * @param GetObjectsByNewBuildingIdByOrderDto $getObjectsByNewBuildingIdByOrderDto
     * @return LengthAwarePaginator
     */
    public function getObjectsByNewBuildingIdByOrder(GetObjectsByNewBuildingIdByOrderDto $getObjectsByNewBuildingIdByOrderDto): LengthAwarePaginator
    {
        $newBuildingListTable = (new NewBuildingList())->getTable();
        $objectTable = (new ObjectModel())->getTable();
        $newBuildingTable = (new NewBuilding())->getTable();
        $customFieldValueTable = (new CustomFieldValue())->getTable();
        $customFieldAnswerTable = (new CustomFieldAnswer())->getTable();
        $typeOfLayoutTable = (new TypeOfLayout())->getTable();

        $query = ObjectModel::query()
            ->whereIn("$objectTable.id", $getObjectsByNewBuildingIdByOrderDto->objectIds)
            ->select([
                "$objectTable.*",
                "$typeOfLayoutTable.layout_path as layout_path",
                "square_cf_value.value as square_value",
                "room_cf_answer.answer as room_value",
                "floor_cf_value.value as floor_value",
                "finish_type_cf_answer.answer as finish_type_value",
                "price_cf_value.value as price_value",
                "section_cf_value.value as section_value",
                "flat_number_cf_value.value as flat_number_value",
            ])
            ->distinct()
            ->join($newBuildingListTable, "$newBuildingListTable.object_id", '=', "$objectTable.id")
            ->join($newBuildingTable, "$newBuildingTable.id", '=', "$newBuildingListTable.new_building_id")
            ->where("$newBuildingTable.code", $getObjectsByNewBuildingIdByOrderDto->newBuildingSeo)
            ->where("$objectTable.house_number", $getObjectsByNewBuildingIdByOrderDto->houseNumber)
            ->leftJoin($customFieldValueTable . ' as square_cf_value', function ($join) use ($objectTable) {
                $join->on('square_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('tool.custom_fields as square_cf')
                            ->whereRaw('square_cf.id = square_cf_value.custom_field_id')
                            ->where('square_cf.slug', '=', 'square');
                    });
            })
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
            ->leftJoin($customFieldValueTable . ' as floor_cf_value', function ($join) use ($objectTable) {
                $join->on('floor_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('tool.custom_fields as floor_cf')
                            ->whereRaw('floor_cf.id = floor_cf_value.custom_field_id')
                            ->where('floor_cf.slug', '=', 'floor_flat');
                    });
            })
            ->leftJoin($customFieldValueTable . ' as finish_type_cf_value', function ($join) use ($objectTable) {
                $join->on('finish_type_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('tool.custom_fields as finish_type_cf')
                            ->whereRaw('finish_type_cf.id = finish_type_cf_value.custom_field_id')
                            ->where('finish_type_cf.slug', '=', 'finish_type');
                    });
            })
            ->leftJoin($customFieldAnswerTable . ' as finish_type_cf_answer', 'finish_type_cf_answer.id', '=', 'finish_type_cf_value.custom_field_answer_id')
            ->leftJoin($customFieldValueTable . ' as price_cf_value', function ($join) use ($objectTable) {
                $join->on('price_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('tool.custom_fields as price_cf')
                            ->whereRaw('price_cf.id = price_cf_value.custom_field_id')
                            ->where('price_cf.slug', '=', 'price');
                    });
            })
            ->leftJoin($customFieldValueTable . ' as section_cf_value', function ($join) use ($objectTable) {
                $join->on('section_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('tool.custom_fields as section_cf')
                            ->whereRaw('section_cf.id = section_cf_value.custom_field_id')
                            ->where('section_cf.slug', '=', 'section');
                    });
            })
            ->leftJoin($customFieldValueTable . ' as flat_number_cf_value', function ($join) use ($objectTable) {
                $join->on('flat_number_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('tool.custom_fields as flat_number_cf')
                            ->whereRaw('flat_number_cf.id = flat_number_cf_value.custom_field_id')
                            ->where('flat_number_cf.slug', '=', 'flat_number');
                    });
            })
            ->join($typeOfLayoutTable, "$typeOfLayoutTable.id", '=', "$objectTable.type_of_layout_id");

        match ($getObjectsByNewBuildingIdByOrderDto->sortWord) {
            ObjectSortEnum::FLAT_NUMBER => $query->orderBy("flat_number_cf_value.value", $getObjectsByNewBuildingIdByOrderDto->orderBy),
            ObjectSortEnum::SECTION => $query->orderBy("section_cf_value.value", $getObjectsByNewBuildingIdByOrderDto->orderBy),
            ObjectSortEnum::PRICE => $query->orderBy("price_cf_value.value", $getObjectsByNewBuildingIdByOrderDto->orderBy),
            ObjectSortEnum::ROOM => $query->orderBy("room_cf_answer.answer", $getObjectsByNewBuildingIdByOrderDto->orderBy),
            ObjectSortEnum::FLOOR => $query->orderBy("floor_cf_value.value", $getObjectsByNewBuildingIdByOrderDto->orderBy),
            ObjectSortEnum::FINISH_TYPE => $query->orderBy("finish_type_cf_answer.answer", $getObjectsByNewBuildingIdByOrderDto->orderBy),
            ObjectSortEnum::SQUARE => $query->orderBy("square_cf_value.value", $getObjectsByNewBuildingIdByOrderDto->orderBy),
            default => $query->orderBy("$objectTable.id", $getObjectsByNewBuildingIdByOrderDto->orderBy),
        };

        $count = $query->count();

        $result = $query
            ->forPage($getObjectsByNewBuildingIdByOrderDto->page, $getObjectsByNewBuildingIdByOrderDto->perPage)
            ->get();

        $resultCollection = $result->map(function (ObjectModel $object) {
            return new GetNewBuildingComplexDetailObjectsDto(
                id: $object->id,
                square: $object->square_value,
                room: (int)$object->room_value,
                seoUrl: $object->seo_url,
                floor: $object->floor_value,
                floors: 9,
                finishType: $object->finish_type_value,
                price: (float)$object->price_value,
                section: $object->section_value,
                flatNumber: $object->flat_number_value,
                address: $object->address,
                layoutUrl: !is_null($object->layout_path) ? Storage::disk('s3')->url($object->layout_path) : null,
            );
        })->toArray();

        return new LengthAwarePaginator(
            items: $resultCollection,
            total: $count,
            perPage: $getObjectsByNewBuildingIdByOrderDto->perPage,
            currentPage: $getObjectsByNewBuildingIdByOrderDto->page
        );
    }


    /**
     * @param string $newBuildingSeoUrl
     * @return array
     */
    public function getNewBuildingComplexDetailObjectsHouseNumbers(string $newBuildingSeoUrl): array
    {
        $newBuildingListTable = (new NewBuildingList())->getTable();
        $objectTable = (new ObjectModel())->getTable();
        $newBuildingTable = (new NewBuilding())->getTable();

        return ObjectModel::query()
            ->join($newBuildingListTable, "$newBuildingListTable.object_id", '=', "$objectTable.id")
            ->join($newBuildingTable, "$newBuildingTable.id", '=', "$newBuildingListTable.new_building_id")
            ->where("$newBuildingTable.code", $newBuildingSeoUrl)
            ->get()
            ->pluck('house_number')
            ->unique()
            ->toArray();
    }

    public function getNewBuildingComplexDetailLayoutTypes(
        string $complexSeo,
        int    $perPage,
        int    $page,
        ?array $objectIds
    ): LengthAwarePaginator
    {
        $newBuildingListTable = (new NewBuildingList())->getTable();
        $objectTable = (new ObjectModel())->getTable();
        $newBuildingTable = (new NewBuilding())->getTable();
        $customFieldValueTable = (new CustomFieldValue())->getTable();
        $customField = (new CustomField())->getTable();
        $customFieldAnswerTable = (new CustomFieldAnswer())->getTable();
        $typeOfLayoutTable = (new TypeOfLayout())->getTable();

        $query = ObjectModel::query()
            ->when(!empty($objectIds), function ($query) use ($objectIds, $objectTable) {
                $query->whereIn("$objectTable.id", $objectIds);
            })
            ->select([
                "$typeOfLayoutTable.id as type_of_layout_id",
                "$typeOfLayoutTable.name as type_of_layout_name",
                "$typeOfLayoutTable.layout_path as type_of_layout_image_path",

                "floor_cf_value.value as floor_value",
                "floor_cf_value.custom_field_id as floor_custom_field_id",

                "room_cf_answer.answer as room_value",
                "room_cf_answer.custom_field_id as room_value_custom_field_id",

                "square_cf_value.value as square_value",
                "square_cf_value.custom_field_id as square_custom_field_id",

                "square_kitchen_cf_value.value as square_kitchen_value",
                "square_kitchen_cf_value.custom_field_id as square_kitchen_custom_field_id",

                DB::raw("COUNT($objectTable.id) as object_count"),
                DB::raw("MIN($objectTable.price) as object_min_price"),

                DB::raw("MIN($objectTable.address) as object_address")

            ])
            ->where("$newBuildingTable.code", $complexSeo)
            ->join($newBuildingListTable, "$newBuildingListTable.object_id", '=', "$objectTable.id")
            ->join($newBuildingTable, "$newBuildingTable.id", '=', "$newBuildingListTable.new_building_id")
            ->join($typeOfLayoutTable, "$typeOfLayoutTable.id", '=', "$objectTable.type_of_layout_id")
            ->leftJoin($customFieldValueTable . ' as floor_cf_value', function ($join) use ($objectTable) {
                $join->on('floor_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('tool.custom_fields as floor_cf')
                            ->whereRaw('floor_cf.id = floor_cf_value.custom_field_id')
                            ->where('floor_cf.slug', '=', 'floor_flat');
                    });
            })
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
            ->leftJoin($customFieldValueTable . ' as square_kitchen_cf_value', function ($join) use ($objectTable) {
                $join->on('square_kitchen_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('tool.custom_fields as square_kitchen_cf')
                            ->whereRaw('square_kitchen_cf.id = square_kitchen_cf_value.custom_field_id')
                            ->where('square_kitchen_cf.slug', '=', 'square_kitchen');
                    });
            })
            ->groupBy([
                "$typeOfLayoutTable.id",
                "$typeOfLayoutTable.name",
                "$typeOfLayoutTable.layout_path",
                "floor_cf_value.value",
                "floor_cf_value.custom_field_id",
                "room_cf_answer.answer",
                "room_cf_answer.custom_field_id",
                "square_cf_value.value",
                "square_cf_value.custom_field_id",
                "square_kitchen_cf_value.value",
                "square_kitchen_cf_value.custom_field_id",
            ]);

        $count = $query->count();

        $result = $query->forPage($page, $perPage)->get();

        $resultCollection = $result->map(function ($object) {
            return new GroupBylLayoutTypeDto(
                name: "$object->room_value комнатная $object->type_of_layout_name",
                id: $object->type_of_layout_id,
                params: [
                    "$object->room_value комн",
                    "$object->square_value м²",
                    "$object->floor_value этаж",
                ],
                count: $object->object_count,
                priceFrom: $object->object_min_price,
                filters: [
                    [
                        'id' => $object->floor_custom_field_id,
                        'value' => [(int)$object->floor_value, (int)$object->floor_value]
                    ],
                    [
                        'id' => $object->room_value_custom_field_id,
                        'value' => [$object->room_value]
                    ],
                    [
                        'id' => $object->square_custom_field_id,
                        'value' => [(int)$object->square_value, (int)$object->square_value]
                    ],
                    [
                        'id' => $object->square_kitchen_custom_field_id,
                        'value' => [(int)$object->square_kitchen_value, (int)$object->square_kitchen_value]
                    ]
                ],
                address: $object->object_address,
                image: !is_null($object->type_of_layout_image_path) ? Storage::disk('s3')->url($object->type_of_layout_image_path) : null

            );
        })->toArray();

        return new LengthAwarePaginator(
            items: $resultCollection,
            total: $count,
            perPage: $perPage,
            currentPage: $page
        );
    }

    public function getById(int $objectId): ObjectDto
    {
        $object = ObjectModel::query()
            ->where('id', $objectId)
            ->first();

        if (is_null($object)) {
            throw new ModelNotFoundException();
        }

        return $object->toDto();
    }

    /**
     * @return array<ObjectDto>
     */
    public function getRentOneDayObjects(): array
    {
        return ObjectModel::query()
            ->where('deal_type', 'rent')
            ->where('short_term_rent', true)
            ->get()
            ->map(function (ObjectModel $objectModel) {
                return $objectModel->toDto();
            })
            ->toArray();
    }
}

