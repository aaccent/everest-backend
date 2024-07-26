<?php

namespace App\Modules\Catalog\Http\Controllers\Categories;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Dto\BreadcrumbDto;
use App\Modules\Catalog\Dto\CatalogComplexesDto;
use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingsDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\BreadcrumbHelper;
use App\Modules\Catalog\Http\Requests\CatalogRequest;
use App\Modules\Catalog\Http\Resources\CatalogResource;
use App\Modules\Catalog\Http\Resources\Category\CategoryResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingComplexDetailResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingComplexResource;
use App\Modules\Catalog\Http\Resources\Type\TypeResource;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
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
    #[OA\Get(
        path: '/api/v1/catalog/new-buildings',
        description: 'Получить все объекты подкатегории "new-building" включая страницу всех ЖК',
        tags: ['Catalog'],
        parameters: [
            new OA\Parameter(
                name: 'chainUrl',
                description: 'ссылка',
                in: 'query',
                required: false,
                schema: new OA\Schema(
                    type: 'string',
                    default: null,
                    enum: ['complexes', 'apartments', 'penthouses']
                ),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ok',
                content: new OA\JsonContent(
                    examples: [
                        'NewBuildingComplex' => new OA\Examples(
                            example: 'NewBuildingComplexResource',
                            summary: 'Пример ответа для complexes',
                            value: [
                                "breadcrumbs" => "string",
                                "categories" => [
                                    [
                                        "id" => 1,
                                        "name" => "string",
                                        "code" => "string",
                                        "mainImg" => "string",
                                        "description" => "string",
                                        "developerLogo" => "string",
                                        "presentationLink" => "string",
                                        "objectsType" => [
                                            "id" => 0,
                                            "name" => "string",
                                            "minArea" => 0,
                                            "minPrice" => 0
                                        ],
                                    ]
                                ]
                            ]
                        ),
                        'Catalog' => new OA\Examples(
                            example: 'CatalogResource',
                            summary: 'Пример ответа для apartments, penthouses и показать все',
                            value: [
                                "breadcrumbs" => "string",
                                "categories" => [
                                    [
                                        "id" => 0,
                                        "name" => "string",
                                        "seoTitle" => "string",
                                        "seoDescription" => "string",
                                        "seoUrl" => "string",
                                        "typeId" => 0,
                                        "subCategories" => []
                                    ]
                                ],
                                "objects" => [
                                    [
                                        "id" => 0,
                                        "title" => "string",
                                        "name" => "string",
                                        "minArea" => 40,
                                        "typeObject" => "string",
                                        "description" => "string",
                                        "price" => 0,
                                        "priceDiscount" => 0,
                                        "userId" => 0,
                                        "mainImagePath" => "string"
                                    ]
                                ]
                            ]
                        ),
                    ],
                ),
            ),
        ],
    )]
    public function getNewBuildings(CatalogRequest $request): JsonResponse
    {
        $path = $request->get('chainUrl');

        $pathParts = explode('/', ltrim(
            string: $path,
            characters: '/'
        ));

        $isComplexes = in_array('complexes', $pathParts);

        $objects = $this->catalogService->getNewBuildings(new GetNewBuildingsDto(
            pathParts: $pathParts,
        ));

        $categories = $this->catalogService->getCategoriesByPathNewBuildings($pathParts);


        if ($isComplexes) {
            $dataComplexes = new CatalogComplexesDto(
                breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbs(ObjectTypeEnum::NEW_BUILDING, $pathParts),
                categories: $categories,
            );

            return $this->successResponse(new NewBuildingComplexResource($dataComplexes));
        }

        $data = new CatalogDto(
            breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbs(ObjectTypeEnum::NEW_BUILDING, $pathParts),
            /** @phpstan-ignore-next-line */
            objectList: $isComplexes ? [] : $objects,
            categories: $categories,
        );

        return $this->successResponse(new CatalogResource($data));
    }

    /**
     * Получение всех категорий Каталога Продажа
     *
     * @return JsonResponse
     */
    #[OA\Get(
        path: '/api/v1/catalog/categories-sale',
        description: 'Получение всех категорий Каталога Продажа',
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
                            items: new OA\Items(ref: '#/components/schemas/CategoryResource')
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
    public function getCategoriesSale(): JsonResponse
    {
        $categories = $this->catalogService->getCategoryCatalogSales();

        return $this->successResponse(CategoryResource::collection($categories));

    }

    /**
     * Получение всех категорий Каталога Аренда
     *
     * @return JsonResponse
     */
    #[OA\Get(
        path: '/api/v1/catalog/categories-rent',
        description: 'Получение всех категорий Каталога Аренда',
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
                            items: new OA\Items(ref: '#/components/schemas/CategoryResource')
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
    public function getCategoriesRent(): JsonResponse
    {
        $categories = $this->catalogService->getCategoryCatalogRent();

        return $this->successResponse(CategoryResource::collection($categories));
    }

    /**
     * Получение всех категорий Каталога Аренда посуточно
     *
     * @return JsonResponse
     */
    #[OA\Get(
        path: '/api/v1/catalog/categories-rent-one-day',
        description: 'Получение всех категорий Каталога Аренда посуточно',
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
                            items: new OA\Items(ref: '#/components/schemas/CategoryResource')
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
    public function getCategoriesRentOneDayRent(): JsonResponse
    {
        $categories = $this->catalogService->getCategoryCatalogRentOneDay();

        return $this->successResponse(CategoryResource::collection($categories));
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

    /**
     * Получить детальную информацию о жилом комплексе и его объекты
     *
     * @param CatalogRequest $request
     * @return JsonResponse
     */
    #[OA\Get(
        path: '/api/v1/catalog/new-building-complex-detail',
        description: 'Получить детальную информацию о жилом комплексе и его объекты',
        tags: ['Catalog'],
        parameters: [
            new OA\Parameter(
                name: 'chainUrl',
                description: 'Код жилого комплекса',
                in: 'query',
                required: true,
                schema: new OA\Schema(
                    type: 'string'
                )
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Success',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/NewBuildingComplexDetailResource'
                )
            )
        ]
    )]
    public function getNewBuildingComplexDetail(CatalogRequest $request): JsonResponse
    {
        $path = $request->get('chainUrl');

        $pathParts = explode('/', ltrim($path, '/'));

        $newBuilding = NewBuilding::where('code', $pathParts)->first();

        if (!$newBuilding) {
            return response()->json([
                'message' => 'Жилой комплекс не найден'
            ], 404);
        }

        $objects = NewBuildingList::query()
            ->join('catalog.objects', 'catalog.new_building_list.object_id', '=', 'catalog.objects.id')
            ->where('catalog.new_building_list.new_building_id', $newBuilding->id)
            ->select('catalog.objects.*')
            ->get();


        $breadcrumbs = BreadcrumbHelper::make()->getBreadcrumbsComplex(
            typeEnum: ObjectTypeEnum::NEW_BUILDING,
            path: $pathParts,
            lastBreadcrumbName: $newBuilding->name,
            lastBreadcrumbCode: $newBuilding->code
        );

        $data = [
            'breadcrumbs' => $breadcrumbs,
            'newBuilding' => $newBuilding,
            'objects' => $objects
        ];

        return $this->successResponse(new NewBuildingComplexDetailResource($data));
    }

}
