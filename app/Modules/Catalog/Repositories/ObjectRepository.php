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
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectSortEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\CategoryHelper;
use App\Modules\Catalog\Models\Complex\Complex;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Catalog\Models\Type\Type;
use App\Modules\Catalog\Models\TypeOfLayout\TypeOfLayout;
use App\Modules\Filter\Models\CategoryFields\CategoryField;
use App\Modules\Filter\Models\CustomField\CustomField;
use App\Modules\Filter\Models\CustomField\CustomFieldAnswer;
use App\Modules\Filter\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Location\Dto\LocationObjectDto;
use App\Modules\Tool\Dto\TagDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldSlugEnum;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use App\Modules\Tool\Helpers\S3Helper;
use App\Modules\Tool\Models\Tag\ObjectTag;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;


class ObjectRepository implements ObjectRepositoryContract
{
    /**
     * @param array $ids
     * @param int $page
     * @param int $perPage
     * @param LocationObjectDto|null $locationObjectDto
     * @param int|null $complexId
     * @param int|null $typeOfLayoutId
     * @param ObjectTypeEnum|null $objectType
     * @param bool|null $isNewObjects
     * @param string|null $dealType
     * @return LengthAwarePaginator
     */
    public function getByIds(
        array              $ids,
        int                $page,
        int                $perPage,
        ?LocationObjectDto $locationObjectDto = null,
        ?int               $complexId = null,
        ?int               $typeOfLayoutId = null,
        ?ObjectTypeEnum    $objectType = null,
        ?bool              $isNewObjects = null,
        ?string            $dealType = null,
        SortFilterEnum     $sortFilter = SortFilterEnum::DEFAULT,
    ): LengthAwarePaginator
    {
        $query = ObjectModel::query()
            ->whereIn("id", $ids)
            ->with(['categories'])
            ->when((!is_null($objectType) && is_null($complexId)), function ($query) use ($objectType) {
                $query->whereHas('categories', function ($categoriesQuery) use ($objectType) {
                    $categoriesQuery->where('type_id', $objectType->value);
                });
            })
            ->when(!is_null($dealType), function ($query) use ($dealType) {
                $query->when($dealType == 'rent', function ($dealTypeQuery) {
                    $dealTypeQuery->where('deal_type', 'rent');
                }, function ($dealTypeQuery) {
                    $dealTypeQuery->where('deal_type', 'sale');
                });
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
            ->when($typeOfLayoutId, function ($query) use ($typeOfLayoutId) {
                $query->where("type_of_layout_id", $typeOfLayoutId);
            })
            ->when(!is_null($complexId), function ($query) use ($complexId) {
                $query->where("complex_id", $complexId);
            })->when($isNewObjects, function ($query) {
                $query->orderByDesc('created_at');
            });

        match ($sortFilter) {
            SortFilterEnum::DEFAULT => $query->orderBy('id'),
            SortFilterEnum::CHEAP_FIRST => $query->orderBy('price'),
            SortFilterEnum::EXPENSIVE_FIRST => $query->orderBy('price', 'desc'),
            SortFilterEnum::PRICE_PER_M2_CHEAP_FIRST => $query->orderBy('price_per_metre'),
            SortFilterEnum::PRICE_PER_M2_EXPENSIVE_FIRST => $query->orderBy('price_per_metre', 'desc'),
            SortFilterEnum::DATE => $query->orderBy('created_at', 'desc'),
            SortFilterEnum::POPULARITY => $query->orderBy('id', 'desc'),
        };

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
                address: $objectModel->address,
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
            houseNumber: $object->house_number,
            seoDescription: $object->seo_description,
            publicationTime: $object->publication_time,
            priceForMeter: $object->price_per_metre,
            price: $object->price,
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
            throw new ModelNotFoundException;
        }

        $fieldValue = 1;

        if ($typeSimilar === 'min_area') {
            $fieldValue = (float)$object->min_area;
        } else if ($typeSimilar === 'price') {
            $fieldValue = (float)$object->price;
        }
        $minValue = $fieldValue - ($fieldValue * $rangePercentage);
        $maxValue = $fieldValue + ($fieldValue * $rangePercentage);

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
        $objectTable = (new ObjectModel())->getTable();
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
                "floors_cf_value.value as floors_value",
            ])
            ->distinct()
            ->where('complex_id', $getObjectsByNewBuildingIdByOrderDto->complexId)
            ->where("$objectTable.house_number", $getObjectsByNewBuildingIdByOrderDto->houseNumber)
            ->leftJoin($customFieldValueTable . ' as square_cf_value', function ($join) use ($objectTable) {
                $join->on('square_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as square_cf')
                            ->whereRaw('square_cf.id = square_cf_value.custom_field_id')
                            ->where('square_cf.slug', '=', 'square');
                    });
            })
            ->leftJoin($customFieldValueTable . ' as room_cf_value', function ($join) use ($objectTable) {
                $join->on('room_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as room_cf')
                            ->whereRaw('room_cf.id = room_cf_value.custom_field_id')
                            ->where('room_cf.slug', '=', CustomFieldSlugEnum::ROOMS->value);
                    });
            })
            ->leftJoin($customFieldAnswerTable . ' as room_cf_answer', 'room_cf_answer.id', '=', 'room_cf_value.custom_field_answer_id')
            ->leftJoin($customFieldValueTable . ' as floor_cf_value', function ($join) use ($objectTable) {
                $join->on('floor_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as floor_cf')
                            ->whereRaw('floor_cf.id = floor_cf_value.custom_field_id')
                            ->where('floor_cf.slug', '=', CustomFieldSlugEnum::FLOOR->value);
                    });
            })
            ->leftJoin($customFieldValueTable . ' as finish_type_cf_value', function ($join) use ($objectTable) {
                $join->on('finish_type_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as finish_type_cf')
                            ->whereRaw('finish_type_cf.id = finish_type_cf_value.custom_field_id')
                            ->where('finish_type_cf.slug', '=', CustomFieldSlugEnum::FURNISH->value);
                    });
            })
            ->leftJoin($customFieldAnswerTable . ' as finish_type_cf_answer', 'finish_type_cf_answer.id', '=', 'finish_type_cf_value.custom_field_answer_id')
            ->leftJoin($customFieldValueTable . ' as price_cf_value', function ($join) use ($objectTable) {
                $join->on('price_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as price_cf')
                            ->whereRaw('price_cf.id = price_cf_value.custom_field_id')
                            ->where('price_cf.slug', '=', 'price');
                    });
            })
            ->leftJoin($customFieldValueTable . ' as section_cf_value', function ($join) use ($objectTable) {
                $join->on('section_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as section_cf')
                            ->whereRaw('section_cf.id = section_cf_value.custom_field_id')
                            ->where('section_cf.slug', '=', 'section');
                    });
            })
            ->leftJoin($customFieldValueTable . ' as flat_number_cf_value', function ($join) use ($objectTable) {
                $join->on('flat_number_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as flat_number_cf')
                            ->whereRaw('flat_number_cf.id = flat_number_cf_value.custom_field_id')
                            ->where('flat_number_cf.slug', '=', 'flat_number');
                    });
            })
            ->leftJoin($customFieldValueTable . ' as floors_cf_value', function ($join) use ($objectTable) {
                $join->on('floors_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as floors_cf')
                            ->whereRaw('floors_cf.id = floors_cf_value.custom_field_id')
                            ->where('floors_cf.slug', '=', CustomFieldSlugEnum::FLOORS->value);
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
                room: $object->room_value,
                floor: $object->floor_value,
                floors: $object->floors_value,
                finishType: $object->finish_type_value,
                price: (float)$object->price_value,
                section: $object->section_value,
                flatNumber: $object->flat_number_value,
                address: $object->address,
                layoutUrl: S3Helper::getUrl($object->layout_path),
                seoUrl: $object->seo_url,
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
     * @param string $complexId
     * @return array
     */
    public function getComplexDetailObjectsHouseNumbers(int $complexId): array
    {
        return ObjectModel::query()
            ->where("complex_id", $complexId)
            ->get()
            ->pluck('house_number')
            ->unique()
            ->toArray();
    }

    public function getComplexDetailLayoutTypes(
        int    $complexId,
        int    $perPage,
        int    $page,
        ?array $objectIds
    ): LengthAwarePaginator
    {
        $objectTable = (new ObjectModel())->getTable();
        $customFieldValueTable = (new CustomFieldValue())->getTable();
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
            ->where('complex_id', $complexId)
            ->join($typeOfLayoutTable, "$typeOfLayoutTable.id", '=', "$objectTable.type_of_layout_id")
            ->leftJoin($customFieldValueTable . ' as floor_cf_value', function ($join) use ($objectTable) {
                $join->on('floor_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as floor_cf')
                            ->whereRaw('floor_cf.id = floor_cf_value.custom_field_id')
                            ->where('floor_cf.slug', '=', CustomFieldSlugEnum::FLOOR->value);
                    });
            })
            ->leftJoin($customFieldValueTable . ' as room_cf_value', function ($join) use ($objectTable) {
                $join->on('room_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as room_cf')
                            ->whereRaw('room_cf.id = room_cf_value.custom_field_id')
                            ->where('room_cf.slug', '=', CustomFieldSlugEnum::ROOMS->value);
                    });
            })
            ->leftJoin($customFieldAnswerTable . ' as room_cf_answer', 'room_cf_answer.id', '=', 'room_cf_value.custom_field_answer_id')
            ->leftJoin($customFieldValueTable . ' as square_cf_value', function ($join) use ($objectTable) {
                $join->on('square_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as square_cf')
                            ->whereRaw('square_cf.id = square_cf_value.custom_field_id')
                            ->where('square_cf.slug', '=', 'square');
                    });
            })
            ->leftJoin($customFieldValueTable . ' as square_kitchen_cf_value', function ($join) use ($objectTable) {
                $join->on('square_kitchen_cf_value.instance_id', '=', "$objectTable.id")
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('filter.custom_fields as square_kitchen_cf')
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
            $roomValue = (int)$object->room_value === 0 ? "$object->room_value" : "$object->room_value комн";
            $text = (int)$object->room_value === 0 ? "$object->room_value" : "$object->room_value комнатная";

            return new GroupBylLayoutTypeDto(
                name: "$text $object->type_of_layout_name",
                id: $object->type_of_layout_id,
                params: [
                    $roomValue,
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
                image: S3Helper::getUrl($object->type_of_layout_image_path)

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
    public function getRentOneDayObjects(
        int    $perPage,
        int    $page,
        ?array $objectIds
    ): LengthAwarePaginator
    {
        $query = ObjectModel::query()
            ->when(!empty($objectIds), function ($query) use ($objectIds) {
                $query->whereIn("id", $objectIds);
            })
            ->where('deal_type', ObjectDealTypeEnum::RENT)
            ->where('short_term_rent', true);

        $count = $query->count();

        $result = $query->forPage($page, $perPage)->get();

        $resultCollection = $result->map(function (ObjectModel $objectModel) {
            return $objectModel->toDto();
        })
            ->toArray();

        return new LengthAwarePaginator(
            items: $resultCollection,
            total: $count,
            perPage: $perPage,
            currentPage: $page
        );
    }
}

