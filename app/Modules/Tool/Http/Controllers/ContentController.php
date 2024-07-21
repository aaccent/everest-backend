<?php

namespace App\Modules\Tool\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingMainPageResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingResource;
use App\Modules\Tool\Contracts\Content\ContentServiceContract;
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
}
