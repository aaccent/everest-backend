<?php

namespace App\Modules\Tool\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class ContactResource extends JsonResource
{
    #[OA\Schema(
        schema: 'ContactResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'id адреса',
                type: 'integer',
            ),
            new OA\Property(
                property: 'address',
                description: 'адрес офиса',
                type: 'string',
            ),
            new OA\Property(
                property: 'email',
                description: 'электронная почта офиса',
                type: 'string',
            ),
            new OA\Property(
                property: 'phone',
                description: 'контактный телефон офиса',
                type: 'string',
            ),
            new OA\Property(
                property: 'photo',
                description: 'изображения офиса',
                type: 'string',
            ),
            new OA\Property(
                property: 'work_week_day_from',
                description: 'начальный рабочий день недели',
                type: 'string',
            ),
            new OA\Property(
                property: 'work_week_day_to',
                description: 'конечный рабочий день недели',
                type: 'string',
            ),
            new OA\Property(
                property: 'work_time_from',
                description: 'час начала работы',
                type: 'string',
            ),
            new OA\Property(
                property: 'work_time_to',
                description: 'конец рабочего дня',
                type: 'string',
            ),
            new OA\Property(
                property: 'latitude',
                description: 'широта',
                type: 'string',
            ),
            new OA\Property(
                property: 'longitude',
                description: 'долгота',
                type: 'string',
            ),
            new OA\Property(
                property: 'city',
                description: 'Города',
                type: 'array',
                items: new OA\Items(
                    properties: [
                        new OA\Property(
                            property: 'id',
                            description: 'id города',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'name',
                            description: 'Название города',
                            type: 'integer'
                        ),
                        new OA\Property(
                            property: 'latitude',
                            description: 'широта',
                            type: 'float'
                        ),
                        new OA\Property(
                            property: 'longitude',
                            description: 'долгота',
                            type: 'float'
                        ),
                    ],
                )
            ),
        ]
    )]

    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'address' => $this->address,
            'email' => $this->email,
            'phone' => $this->phone,
            'photo' => $this->photo,
            'work_week_day_from' => $this->work_week_day_from,
            'work_week_day_to' => $this->work_week_day_to,
            'work_time_from' => $this->work_time_from,
            'work_time_to' => $this->work_time_to,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'city' => $this->city
        ];
    }
}
