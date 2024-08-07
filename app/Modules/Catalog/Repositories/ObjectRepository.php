<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Dto\Object\ObjectDetailDto;
use App\Modules\Catalog\Dto\Object\ObjectGalleryDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Models\Object\ObjectGallery;
use App\Modules\Catalog\Models\Object\ObjectModel;

class ObjectRepository implements ObjectRepositoryContract
{
    /**
     * @param array<int> $ids
     * @return array<ObjectDto>
     */
    public function getByIds(array $ids): array
    {
        return ObjectModel::query()
            ->whereIn('id', $ids)
            ->get()
            ->map(function (ObjectModel $objectModel) {
                return $objectModel->toDto();
            })
            ->toArray();
    }

    public function getObjectsWithMinPrice(array $objectIds, int $limit = 5): array
    {
        return ObjectModel::query()
            ->whereIn('id', $objectIds)
            ->orderBy('price', 'asc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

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
        );
    }

    public function getByCode(string $code): ObjectDto
    {
        $object = ObjectModel::query()
            ->where('seo_url', $code)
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

    public function getCharacteristics(): array
    {
        return [
            [
                'name' => 'Основные',
                'characteristics' => [
                    [
                        'name' => 'ID объекта',
                        'value' => 1272130,
                    ],
                    [
                        'name' => 'Тип недвижимости',
                        'value' => 'Квартира',
                    ],
                    [
                        'name' => 'Комнатность',
                        'value' => 1,
                    ],
                    [
                        'name' => 'Этаж',
                        'value' => '2/19',
                    ],
                    [
                        'name' => 'Общая площадь',
                        'value' => '35 м²',
                    ],
                    [
                        'name' => 'Чистовая отделка',
                        'value' => 'Нет',
                    ],
                    [
                        'name' => 'Площадь кухни',
                        'value' => '8 м²',
                    ],
                    [
                        'name' => 'Площадь комнаты',
                        'value' => '15 м²',
                    ],
                    [
                        'name' => 'Площадь санузла',
                        'value' => '4 м²',
                    ],
                    [
                        'name' => 'Площадь лоджии',
                        'value' => '3 м²',
                    ],
                    [
                        'name' => 'Вид из окон',
                        'value' => 'Во двор',
                    ]
                ]
            ],
            [
                'name' => 'Дом',
                'characteristics' => [
                    [
                        'name' => 'Год постройки',
                        'value' => 2016,
                    ],
                    [
                        'name' => 'Тип постройки',
                        'value' => 'Кирпич',
                    ],
                    [
                        'name' => 'Количество этажей',
                        'value' => 19,
                    ],
                    [
                        'name' => 'Лифт',
                        'value' => 'Да',
                    ],
                    [
                        'name' => 'Тип отопления',
                        'value' => 'Централизованное',
                    ],
                    [
                        'name' => 'Тип водоснабжения',
                        'value' => 'Централизованное',
                    ]
                ]
            ],
            [
                'name' => 'Двор',
                'characteristics' => [
                    [
                        'name' => 'Тип двора',
                        'value' => 'Закрытый',
                    ],
                    [
                        'name' => 'Парковка',
                        'value' => 'Подземная',
                    ],
                    [
                        'name' => 'Благоустройство',
                        'value' => 'Зоны отдыха'
                    ],
                ]
            ]
        ];
    }
}

