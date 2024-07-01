<?php

namespace App\Http;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Api documentation',
)]
#[OA\PathItem(
    path: '/api/v1/'
)]

#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer'
)]


#[OA\Schema(
    schema: 'Meta',
    properties: [
        new OA\Property(
            property: 'current_page',
            description: 'Текущая станица',
            type: 'integer'
        ),
        new OA\Property(
            property: 'from',
        ),
        new OA\Property(
            property: 'last_page',
            description: 'Последняя страница',
            type: 'integer'
        ),
        new OA\Property(
            property: 'path',
            type: 'string'
        ),
        new OA\Property(
            property: 'per_page',
            type: 'integer'
        ),
        new OA\Property(
            property: 'to',
            type: 'integer'
        ),
        new OA\Property(
            property: 'total',
            type: 'integer'
        ),
        new OA\Property(
            property: 'links',
            type: 'array',
            items: new OA\Items(
                properties: [
                    new OA\Property(
                        property: 'url',
                        type: 'string',
                    ),
                    new OA\Property(
                        property: 'label',
                        type: 'string',
                    ),
                    new OA\Property(
                        property: 'active',
                        type: 'boolean',
                    ),
                ]
            )
        ),
    ]
)]
class OpenApiSpec
{

}
