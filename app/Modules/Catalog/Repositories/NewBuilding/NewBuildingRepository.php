<?php

namespace App\Modules\Catalog\Repositories\NewBuilding;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Dto\NewBuilding\GroupedObjectDTO;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingBuildingProgressDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingBuildingProgress;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Tool\Dto\Banner\NewBuildingBannerDto;
use App\Modules\Tool\Dto\DocumentDto\DocumentDto;
use App\Modules\Tool\Dto\TagDto;
use App\Modules\Tool\Models\CategoryFields\CategoryField;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomFieldValue\CustomFieldValue;
use App\Modules\Tool\Models\DocumentationProject\DocumentationProject;
use App\Modules\Tool\Models\Tag\ObjectTag;
use Exception;
use Illuminate\Database\Eloquent\Builder;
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
        return NewBuilding::query()
            ->where('on_home_page', true)
            ->limit(5)
            ->with(['objects' => function ($query) {
                $query->with(['customFieldsValues' => function ($query) {
                    $query->whereHas('customField', function ($q) {
                        $q->where('slug', 'square');
                    })->orderByRaw('CAST(value->>0 AS NUMERIC) ASC');
                }]);
            }])
            ->orderByDesc('id')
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
                            description: $object->description,
                            price: $object->price,
                            priceDiscount: $object->price_discount,
                            h1: $object->h1,
                            userId: $object->user_id,
                            mainImagePath: $object->main_img_path,
                            publicationTime: $object->publication_time,
                            latitude: $object->latitude,
                            longitude: $object->longitude,
                            complexName: $object->getComplexName(),
                        );
                    })->toArray(),
                    tags: $newBuilding->tags->map(function (ObjectTag $objectTag) {
                        return new TagDto(
                            id: $objectTag->tag->id,
                            name: $objectTag->tag->name,
                        );
                    })->toArray(),
                    latitude: $newBuilding->latitude,
                    longitude: $newBuilding->longitude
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
        return [
            [
                [
                    'name' => 'Застройщик',
                    'value' => 'Донстрой',
                ],
                [
                    'name' => 'Класс объекта',
                    'value' => 'Бизнес',
                ],
                [
                    'name' => 'Срок сдачи',
                    'value' => 'II кв. 2025 год',
                ],
                [
                    'name' => 'Корпусов',
                    'value' => 2,
                ],
                [
                    'name' => 'Этажность',
                    'value' => 24,
                ],
                [
                    'name' => 'Кол-во квартир',
                    'value' => 223,
                ],
                [
                    'name' => 'Площадь квартир',
                    'value' => '23.41 - 75.67 м²',
                ],
                [
                    'name' => 'Материал стен',
                    'value' => 'Кирпич',
                ],
                [
                    'name' => 'Кол-во машино-мест',
                    'value' => 321,
                ],
            ],
        ];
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
                presentation_link: $newBuilding->presentation_link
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
                            complexName: $object->getComplexName(),
                            seoUrl: $object->seo_url,
                            minArea: $object->customFieldsValues?->first()->value,
                            typeObject: $object->type_object,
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
                    longitude: $newBuilding->longitude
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
}
