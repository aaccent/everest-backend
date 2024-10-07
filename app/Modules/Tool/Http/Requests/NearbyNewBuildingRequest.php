<?php

namespace App\Modules\Tool\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;


class NearbyNewBuildingRequest extends FormRequest
{
    #[OA\Schema(
        schema: 'NearbyNewBuildingRequest',
        required: ['location'],
        properties: [
            new OA\Property(
                property: 'location',
                description: 'Данные о местоположении для поиска ЖК',
                required: ['center', 'radius'],
                properties: [
                    new OA\Property(
                        property: 'center',
                        description: 'Центральная точка поиска (координаты)',
                        required: ['latitude', 'longitude'],
                        properties: [
                            new OA\Property(
                                property: 'latitude',
                                description: 'Широта для поиска',
                                type: 'number',
                                format: 'float',
                                example: 53.740627
                            ),
                            new OA\Property(
                                property: 'longitude',
                                description: 'Долгота для поиска',
                                type: 'number',
                                format: 'float',
                                example: 91.442516
                            ),
                        ],
                        type: 'object'
                    ),
                    new OA\Property(
                        property: 'radius',
                        description: 'Радиус поиска в километрах',
                        type: 'integer',
                        example: 10
                    ),
                ],
                type: 'object'
            )
        ]
    )]
    public function rules(): array
    {
        return [
            'location.center.latitude' => 'required|numeric',
            'location.center.longitude' => 'required|numeric',
            'location.radius' => 'required|numeric|min:1',
        ];
    }
}
