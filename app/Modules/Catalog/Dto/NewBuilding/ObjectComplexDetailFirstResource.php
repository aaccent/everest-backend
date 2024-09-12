<?php

    namespace App\Modules\Catalog\Dto\NewBuilding;

    use Illuminate\Http\Request;
    use Illuminate\Http\Resources\Json\JsonResource;
    use Illuminate\Support\Facades\Storage;
    use OpenApi\Attributes as OA;

    class ObjectComplexDetailFirstResource extends JsonResource
    {
        /**
         * Transform the resource into an array.
         *
         * @param \Illuminate\Http\Request $request
         * @return array
         */
        #[OA\Schema(
            schema: 'ObjectComplexDetailFirstResource',
            properties: [
                new OA\Property(
                    property: 'id',
                    description: 'ID объекта',
                    type: 'integer'
                ),
                new OA\Property(
                    property: 'title',
                    description: 'Заголовок объекта',
                    type: 'string'
                ),
                new OA\Property(
                    property: 'h1',
                    description: 'H1 заголовок объекта',
                    type: 'string'
                ),
                new OA\Property(
                    property: 'seoUrl',
                    description: 'SEO URL объекта',
                    type: 'string'
                ),
                new OA\Property(
                    property: 'name',
                    description: 'Название объекта',
                    type: 'string'
                ),
                new OA\Property(
                    property: 'area',
                    description: 'Площадь объекта',
                    type: 'number',
                    format: 'float'
                ),
                new OA\Property(
                    property: 'description',
                    description: 'Описание объекта',
                    type: 'string'
                ),
                new OA\Property(
                    property: 'priceDiscount',
                    description: 'Скидка на цену объекта',
                    type: 'number',
                    format: 'float'
                ),
                new OA\Property(
                    property: 'dealType',
                    description: 'Тип сделки с объектом',
                    type: 'string'
                ),
                new OA\Property(
                    property: 'price',
                    description: 'Цена объекта',
                    type: 'integer'
                ),
                new OA\Property(
                    property: 'houseNumber',
                    description: 'Номер дома объекта',
                    type: 'integer'
                ),
                new OA\Property(
                    property: 'section',
                    description: 'Секция объекта',
                    type: 'string'
                ),
                new OA\Property(
                    property: 'gallery',
                    description: 'Галерея изображений объекта',
                    type: 'array',
                    items: new OA\Items(
                        description: 'Список путей к изображениям в галерее',
                        type: 'string'
                    )
                ),
                new OA\Property(
                    property: 'characteristics',
                    description: 'Характеристики объекта',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(
                                property: 'name',
                                description: 'Название характеристики',
                                type: 'string'
                            ),
                            new OA\Property(
                                property: 'value',
                                description: 'Значение характеристики',
                                type: 'integer'
                            ),
                        ],
                        type: 'object'
                    )
                ),
            ],
            type: 'object'
        )]
        public function toArray(Request $request): array
        {
            return [
                'id' => (int) $this->id,
                'title' => $this->title,
                'h1' => $this->h1,
                'seoUrl' => $this->seoUrl,
                'name' => $this->name,
                'area' => (float) $this->min_area,
                'description' => $this->description,
                'priceDiscount' => (float) $this->price_discount,
                'dealType' => $this->deal_type->name,
                'price' => (float) $this->price,
                'houseNumber' => (int) $this->house_number,
                'section' => $this->section,
                'gallery' => $this->gallery,
                'characteristics' => [
                    [
                        'name' => 'Секция',
                        'value' => (int) $this->section,
                    ],
                    [
                        'name' => 'Номер квартиры',
                        'value' => (int) $this->id,
                    ],
                    [
                        'name' => 'Количество комнат',
                        'value' => '1', // Используйте данные из вашей модели
                    ],
                    [
                        'name' => 'Площадь',
                        'value' => (int) $this->min_area,
                    ],
                    [
                        'name' => 'Этаж',
                        'value' => '1',
                    ],
                    [
                        'name' => 'Тип отделки',
                        'value' => 'чистовая',
                    ],
                    [
                        'name' => 'Стоимость',
                        'value' => (int) $this->price,
                    ],
                ],
            ];
        }
    }
