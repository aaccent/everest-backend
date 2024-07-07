<?php

namespace App\Modules\Catalog\Http\Controllers\Categories;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Http\Requests\CatalogRequest;
use App\Modules\Catalog\Http\Resources\CatalogResource;
use App\Modules\Catalog\Http\Resources\Type\TypeResource;
use App\Modules\Catalog\Models\Type\Type;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class CategoryController extends Controller
{
    public function __construct(
        public CatalogServiceContract $catalogService
    )
    {
    }

    /**
     * Get all categories and their types.
     *
     * @return JsonResponse
     */
    #[OA\Get(
        path: '/api/v1/catalog/all-categories',
        description: 'Retrieve all categories along with their associated types.',
        summary: 'Get all categories and their types',
        security: [['bearerAuth' => []]],
        tags: ['Catalog'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Success',
                content: [
                    'application/json' => [
                        'schema' => [
                            'type' => 'object',
                            'properties' => [
                                'data' => [
                                    'type' => 'array',
                                    'items' => ['$ref' => '#/components/schemas/TypeResource']
                                ],
                                'message' => ['type' => 'string', 'default' => 'Success']
                            ]
                        ]
                    ]
                ]
            )
        ]
    )]
    public function getAllCategories(): JsonResponse
    {
        $objects = $this->catalogService->getAllCategories();

        return $this->successResponse(TypeResource::collection($objects));
    }

    public function getAllSubCategories($category)
    {

    }

    #[OA\Get(
        path: 'api/v1/catalog/secondary-housing',
        description: 'Получение вторички',
        security: [
            ['bearerAuth' => []]
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: "#/components/schemas/CatalogRequest",
            )
        ),
        tags: ['Catalog'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            ref: "#/components/schemas/CatalogResource"
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            default: 'Упех'
                        ),
                    ]
                )
            ),
        ]
    )]
    public function getSecondaryHousing(CatalogRequest $request): JsonResponse
    {
        $pathParts = explode('/', ltrim(
            string: $request->string('query.chainUrl'),
            characters: '/'
        ));

        $objects = $this->catalogService->getSecondaryHousing(new GetSecondaryHousingDto(
            pathParts: $pathParts,
        ));

        $data = new CatalogDto(
            breadcrumbs: '',
            objectList: $objects,
        );

        return $this->successResponse(new CatalogResource($data));
    }

}
