<?php

namespace App\Modules\Tool\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingBannerResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingMainPageResource;
use App\Modules\Catalog\Http\Resources\ObjectResource;
use App\Modules\Location\Http\Resources\CountryWithCitiesResource;
use App\Modules\Tool\Contracts\Content\ContentServiceContract;
use App\Modules\Tool\Http\Requests\GetCitiesRequest;
use App\Modules\Tool\Http\Requests\NearbyNewBuildingRequest;
use App\Modules\Tool\Http\Resources\BonusResource;
use App\Modules\Tool\Http\Resources\DocumentResource;
use App\Modules\Tool\Http\Resources\ExclusiveOfferResource;
use App\Modules\Tool\Http\Resources\ServiceBannerResource;
use Illuminate\Http\JsonResponse;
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

    #[OA\Post(
        path: '/api/v1/location/country/{countryId}',
        description: 'Получение городов',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: "#/components/schemas/GetCitiesRequest",
            )
        ),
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
    public function getCities(int $countryId, GetCitiesRequest $request): JsonResponse
    {
        $response = $this->contentService->getCity(
            countryId: $countryId,
            isOffice: $request->boolean('isOffice')
        );

        return $this->successResponse(new CountryWithCitiesResource($response));
    }

    #[OA\Get(
        path: '/api/v1/info/new-buildings-banner',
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

    #[OA\Get(
        path: '/api/v1/info/service-banner',
        description: 'Получение баннера услуги',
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
                                ref: '#/components/schemas/ServiceBannerResource'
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
    public function getServiceBanner(): JsonResponse
    {
        $response = $this->contentService->retrieveServiceBanner();

        return $this->successResponse(new ServiceBannerResource($response));
    }

    #[OA\Post(
        path: '/api/v1/info/nearby-complexes',
        description: 'Получение ближайших объектов ЖК на детельной странице ЖК',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: "#/components/schemas/NearbyNewBuildingRequest",
            )
        ),
        tags: ['Location'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успех',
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
    public function getNearbyComplexObjectsByLocation(NearbyNewBuildingRequest $request): JsonResponse
    {
        $latitude = $request->input('location.center.latitude');
        $longitude = $request->input('location.center.longitude');
        $radius = $request->input('location.radius', 10);

        $response = $this->contentService->getNearbyNewBuildings($latitude, $longitude, $radius);

        return $this->successResponse(NewBuildingMainPageResource::collection($response));
    }

    #[OA\Get(
        path: '/api/v1/info/bonuses',
        description: 'Получение блока бонусов',
        tags: ['BlocksComplexDetailPage'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успех',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: '#/components/schemas/BonusResource'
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
    public function getBonuses(): JsonResponse
    {
        $response = $this->contentService->getAllBonuses();

        return $this->successResponse(BonusResource::collection($response));
    }


    #[OA\Get(
        path: '/api/v1/info/exclusive-offers',
        description: 'Получение блока эксклюзивных предложений ЖК',
        tags: ['BlocksComplexDetailPage'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успех',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: '#/components/schemas/ExclusiveOfferResource'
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
    public function getExclusiveOffers(): JsonResponse
    {
        $response = $this->contentService->getAllExclusiveOffers();

        return $this->successResponse(new ExclusiveOfferResource($response));
    }


    #[OA\Get(
        path: '/api/v1/info/documents-by-complex/{complexCode}',
        description: 'Получение документов по коду ЖК',
        tags: ['BlocksComplexDetailPage'],
        parameters: [
            new OA\Parameter(
                name: 'complexCode',
                description: 'code',
                in: 'path',
                example: 'gk-testovyi-odin'
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успех',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: '#/components/schemas/DocumentResource'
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
    public function getDocumentsByComplexCode(string $complexCode): JsonResponse
    {
        $documents = $this->contentService->getDocumentsByComplexCode($complexCode);

        return $this->successResponse(DocumentResource::collection($documents));
    }
}
