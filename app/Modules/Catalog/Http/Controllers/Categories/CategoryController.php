<?php

namespace App\Modules\Catalog\Http\Controllers\Categories;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Http\Requests\CatalogRequest;
use App\Modules\Catalog\Http\Resources\CatalogResource;
use App\Modules\Catalog\Http\Resources\Type\TypeResource;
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
        description: 'Получение всех категорий с их подкатегориями',
        security: [
            ['bearerAuth' => []]
        ],
        tags: ['Catalog'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Success',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/TypeResource')
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            default: 'Success'
                        )
                    ],
                    type: 'object'
                )
            )
        ]
    )]
    public function getAllCategories(): JsonResponse
    {
        $objects = $this->catalogService->getAllCategories();

        return $this->successResponse(TypeResource::collection($objects));
    }

//    /**
//     * Get all subcategories for a given category.
//     *
//     * @param CatalogRequest $request
//     * @return JsonResponse
//     */
//    #[OA\Post(
//        path: '/api/v1/catalog/categories/subcategories',
//        description: 'Retrieve all subcategories for a given category.',
//        security: [
//            ['bearerAuth' => []]
//        ],
//        requestBody: new OA\RequestBody(
//            content: new OA\JsonContent(
//                properties: [
//                    new OA\Property(
//                        property: 'query.chainUrl',
//                        description: 'URL chain of the category',
//                        type: 'string'
//                    )
//                ]
//            )
//        ),
//        tags: ['Catalog'],
//        responses: [
//            new OA\Response(
//                response: 200,
//                description: 'Success',
//                content: new OA\JsonContent(
//                    properties: [
//                        new OA\Property(
//                            property: 'data',
//                            type: 'array',
//                            items: new OA\Items(ref: '#/components/schemas/CategoryResource')
//                        ),
//                        new OA\Property(
//                            property: 'message',
//                            type: 'string',
//                            default: 'Success'
//                        )
//                    ],
//                    type: 'object'
//                )
//            )
//        ]
//    )]
    public function getAllSubCategories(CatalogRequest $request)
    {
        $pathParts = explode('/', ltrim(
            string: $request->string('query.chainUrl'),
            characters: '/'
        ));

        $objects = $this->catalogService->getSecondaryHousing(new GetSecondaryHousingDto(
            pathParts: $pathParts,
        ));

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

        $categories = $this->catalogService->getCategoriesByPath($pathParts);

        $data = new CatalogDto(
            breadcrumbs: '',
            objectList: $objects,
            categories: $categories
        );

        return $this->successResponse(new CatalogResource($data));
    }

}
