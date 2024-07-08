<?php

namespace App\Modules\Catalog\Http\Controllers\Categories;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Http\Requests\CatalogRequest;
use App\Modules\Catalog\Http\Resources\CatalogResource;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Resources\Category\CategoryCollection;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class CategoryController extends Controller
{
    public function __construct(
        public CatalogServiceContract $catalogService
    )
    {
    }

    public function getAllCategories()
    {
        $categories = Category::whereNull('parent_id')
            ->with('children')
            ->get();

        return $this->successResponse((new CategoryCollection($categories))->toArray(request()));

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
