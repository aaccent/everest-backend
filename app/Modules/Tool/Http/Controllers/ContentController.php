<?php

namespace App\Modules\Tool\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingBannerResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingMainPageResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingResource;
use App\Modules\Catalog\Http\Resources\ObjectResource;
use App\Modules\Location\Http\Resources\CountryWithCitiesResource;
use App\Modules\Tool\Contracts\Content\ContentServiceContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Js;
use OpenApi\Attributes as OA;

class ContentController extends Controller
{
    public function __construct(
        public ContentServiceContract $contentService
    )
    {
    }

    #[OA\Get(
        path: '/api/v1/info/get-new-buildings',
        description: 'Получение новостроек на главной ',
        tags: ['HomePage'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: '#/components/schemas/NewBuildingMainPageResource'
                            )
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            default: 'Успех'
                        ),
                    ]
                )
            ),
        ]
    )]
    public function getNewBuildings(): JsonResponse
    {
        $response = $this->contentService->getNewBuildings();

        return $this->successResponse(NewBuildingMainPageResource::collection($response));
    }

    #[OA\Get(
        path: '/api/v1/info/new-objects',
        description: 'Получение новинок на главной странице',
        tags: ['HomePage'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: '#/components/schemas/ObjectResource'
                            )
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            default: 'Успех'
                        ),
                    ]
                )
            ),
        ]
    )]
    public function getNewObjects(): JsonResponse
    {
        $response = $this->contentService->getNewObjects();

        return $this->successResponse(ObjectResource::collection($response));
    }

    #[OA\Get(
        path: '/api/v1/location/country/{countryId}',
        description: 'Получение городов',
        tags: ['Location'],
        parameters: [
            new OA\Parameter(
                name: 'countryId',
                description: 'id города (1 - Россия)',
                in: 'path',
                example: 1
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: '#/components/schemas/CountryWithCitiesResource'
                            )
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            default: 'Успех'
                        ),
                    ]
                )
            ),
        ]
    )]
    public function getCountry(int $countryId): JsonResponse
    {
        $response = $this->contentService->getCity($countryId);

        return $this->successResponse(new CountryWithCitiesResource($response));
    }

    #[OA\Get(
        path: '/api/v1/info/get-new-buildings-banner',
        description: 'Получение баннера новостроек',
        tags: ['HomePage'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: '#/components/schemas/NewBuildingBannerResource'
                            )
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            default: 'Успех'
                        ),
                    ]
                )
            ),
        ]
    )]
    public function getNewBuildingsComplexBanner(): JsonResponse
    {
        $response = $this->contentService->getNewBuildingsComplexBannerCatalog();

        return $this->successResponse(NewBuildingBannerResource::collection($response));
    }
}
