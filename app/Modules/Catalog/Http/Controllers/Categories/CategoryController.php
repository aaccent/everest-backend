<?php

namespace App\Modules\Catalog\Http\Controllers\Categories;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\GetNewBuildingsDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\BreadcrumbHelper;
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
     * Получение всех категорий с их подкатегориями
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

    /**
     * Получить все объекты подкатегории "new-building"
     *
     * @param CatalogRequest $request
     * @return JsonResponse
     */
    #[OA\Post(
        path: '/api/v1/catalog/new-buildings',
        description: 'Получить все объекты подкатегории "new-building"',
        tags: ['Catalog'],
        parameters: [
            new OA\Parameter(
                name: 'chainUrl',
                description: 'ссылка',
                in: 'query',
                required: false,
                schema: new OA\Schema(
                    type: 'string',
                    default: null
                ),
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
                            ref: "#/components/schemas/CatalogResource"
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            default: 'Успех'
                        ),
                    ],
                )
            )
        ]
    )]
    public function getNewBuildings(CatalogRequest $request): JsonResponse
    {
        $path = $request->get('chainUrl');

        $pathParts = explode('/', ltrim(
            string: $path,
            characters: '/'
        ));

        $objects = $this->catalogService->getNewBuildings(new GetNewBuildingsDto(
            pathParts: $pathParts,
        ));

        $categories = $this->catalogService->getCategoriesByPathNewBuildings($pathParts);

        $data = new CatalogDto(
            breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbs(ObjectTypeEnum::NEW_BUILDING, $pathParts),
            objectList: $objects,
            categories: $categories
        );

        return $this->successResponse(new CatalogResource($data));
    }

    public function getNewBuildingsComplexes(CatalogRequest $request): JsonResponse
    {
        $path = $request->get('chainUrl');

        $pathParts = explode('/', ltrim(
            string: $path,
            characters: '/'
        ));

        $objects = $this->catalogService->getNewBuildingsComplexes(new GetNewBuildingsDto(
            pathParts: $pathParts,
        ));

        $categories = $this->catalogService->getCategoriesByPathComplex($pathParts);

        $data = new CatalogDto(
            breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbs(ObjectTypeEnum::NEW_BUILDING, $pathParts), //универсальный метод получения
            objectList: $objects,
            categories: $categories
        );

        return $this->successResponse(new CatalogResource($data));
    }

    #[OA\Get(
        path: '/api/v1/catalog/secondary-housing',
        description: 'Получение вторички',
        tags: ['Catalog'],
        parameters: [
            new OA\Parameter(
                name: 'chainUrl',
                description: 'ссылка',
                in: 'query',
                required: false,
                schema: new OA\Schema(
                    type: 'string',
                    default: null
                ),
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
                            ref: "#/components/schemas/CatalogResource"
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
    public function getSecondaryHousing(CatalogRequest $request): JsonResponse
    {
        $path = $request->get('chainUrl');

        $pathParts = explode('/', ltrim(
            string: $path,
            characters: '/'
        ));

        $objects = $this->catalogService->getSecondaryHousing(new GetSecondaryHousingDto(
            pathParts: $pathParts,
        ));

        $categories = $this->catalogService->getCategoriesByPath($pathParts);

        $data = new CatalogDto(
            breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbs(ObjectTypeEnum::SECONDARY, $pathParts),
            objectList: $objects,
            categories: $categories
        );

        return $this->successResponse(new CatalogResource($data));
    }

}
