<?php

namespace App\Modules\Catalog\Http\Controllers\Categories;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Contracts\Type\TypeServiceContract;
use App\Modules\Catalog\Dto\CatalogComplexesDto;
use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingsDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingComplexDetailDTO;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Factory\CategoryFactory;
use App\Modules\Catalog\Helpers\BreadcrumbHelper;
use App\Modules\Catalog\Http\Requests\CatalogRequest;
use App\Modules\Catalog\Http\Requests\GetSimilarRequest;
use App\Modules\Catalog\Http\Resources\CatalogResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingComplexDetailResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingComplexResource;
use App\Modules\Catalog\Http\Resources\Object\ObjectPageDetailResource;
use App\Modules\Catalog\Http\Resources\Object\ObjectPageResource;
use App\Modules\Catalog\Http\Resources\Object\SimmilarObjectResource;
use App\Modules\Catalog\Http\Resources\Type\TypeResource;
use App\Modules\Location\Dto\LocationObjectDto;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class CategoryController extends Controller
{
    public function __construct(
        public CatalogServiceContract $catalogService,
        public TypeServiceContract    $typeService,
    )
    {
    }

    /**
     * Получение всех категорий с их подкатегориями
     *
     * @return JsonResponse
     */
    #[OA\Get(
        path: '/api/v1/category/{category_type}',
        description: 'Получение всех категорий с их подкатегориями',
        tags: ['Catalog'],
        parameters: [
            new OA\Parameter(
                name: 'category_type',
                description: 'ссылка',
                in: 'path',
                required: false,
                allowEmptyValue: true,
                schema: new OA\Schema(
                    type: 'string',
                    default: null,
                    enum: ['sale', 'rent', 'rent_one_day']
                )

            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Success',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                ref: '#/components/schemas/TypeResource'
                            )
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
    public function getAllCategories(?ObjectDealTypeEnum $dealType = null): JsonResponse
    {
        $dealType = !is_null($dealType) ? $dealType : null;

        $objects = CategoryFactory::getCatalogMethod($dealType);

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
                                "id" => 0,
                                "name" => "string",
                                "seoUrl" => "string",
                                "count" => 0,
                                "description" => "string",
                                "breadcrumbs" => [
                                    "name" => "string",
                                    "seo" => "string"
                                ],
                                "categories" => [
                                    [
                                        "id" => 1,
                                        "name" => "string",
                                        "address" => "string",
                                        "minPrice" => 0,
                                        "tags" => [
                                            "id" => 0,
                                            "name" => "string",
                                        ],
                                        "status" => "2024-09-09 13:13:56",
                                        "seoUrl" => "string",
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
                                "data" => [
                                    "id" => 0,
                                    "name" => "string",
                                    "seoUrl" => "string",
                                    "count" => 0,
                                    "description" => "string",
                                    "breadcrumbs" => [
                                        "name" => "string",
                                        "seo" => "string"
                                    ],
                                    "categories" => [
                                        [
                                            "id" => 0,
                                            "name" => "string",
                                            "description" => "string",
                                            "seoUrl" => "string",
                                            "type" => "string",
                                            "imageUrl" => "string",
                                            "count" => 0,
                                            "subCategories" => []
                                        ]
                                    ],
                                    "objects" => [
                                        [
                                            "id" => 0,
                                            "name" => "string",
                                            "complexName" => "string",
                                            "address" => "string",
                                            "seoUrl" => "string",
                                            "minArea" => 0,
                                            "typeObject" => 0,
                                            "description" => 0,
                                            "isReserved" => false,
                                            "price" => 0,
                                            "priceDiscount" => 0,
                                            "userId" => 0,
                                            "gallery" => [
                                                "images" => [
                                                    "string"
                                                ],
                                                "count" => 0
                                            ],
                                            "completionDate" => "2024-09-09 13:13:56",
                                            "publicationTime" => "2024-09-09 13:13:56",
                                            "tags" => [
                                                "id" => 0,
                                                "name" => "string",
                                            ],
                                        ]
                                    ]
                                ],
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
        $sort = $request->enum('sort', SortFilterEnum::class);

        $objects = $this->catalogService->getNewBuildings(new GetNewBuildingsDto(
            pathParts: $pathParts,
            sortType: $sort,
            filters: $request->toFilterDto(),
        ),
            rent: $request->boolean('rent'),
            page: $request->integer('page', 1),
            perPage: $request->integer('perPage', 32),
            locationObjectDto: !is_null($request->get('location')) ? new LocationObjectDto(
                latitude: $request->float('location.center.latitude'),
                longitude: $request->float('location.center.longitude'),
                radius: $request->float('location.radius'),
            ) : null
        );

        $categories = $this->catalogService->getCategoriesByPathNewBuildings(
            $pathParts,
            $sort,
            $request->toFilterDto(),
            !is_null($request->get('location')) ? new LocationObjectDto(
                latitude: $request->float('location.center.latitude'),
                longitude: $request->float('location.center.longitude'),
                radius: $request->float('location.radius'),
            ) : null
        );

        $typeDto = $this->typeService->getTypeByEnum(ObjectTypeEnum::NEW_BUILDING);

        if ($isComplexes) {
            $dataComplexes = new CatalogComplexesDto(
                type: $typeDto,
                breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbs(ObjectTypeEnum::NEW_BUILDING, $pathParts),
                categories: $categories,
                objects: []
            );

            return $this->successResponse(new NewBuildingComplexResource($dataComplexes));
        }

        $data = new CatalogDto(
            type: $typeDto,
            breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbs(ObjectTypeEnum::NEW_BUILDING, $pathParts),
            /** @phpstan-ignore-next-line */
            objectList: $isComplexes ? [] : $objects->items(),
            total: $objects->total(),
            page: $objects->currentPage(),
            perPage: $objects->perPage(),
            categories: $categories,
        );

        return $this->successResponse(new CatalogResource($data));
    }

    #[OA\Post(
        path: '/api/v1/catalog/{typeObject}',
        description: 'Получение вторички',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: "#/components/schemas/CatalogRequest",
            )
        ),
        tags: ['Catalog'],
        parameters: [
            new OA\Parameter(
                name: 'typeObject',
                description: 'Тип',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'string',
                    enum: [
                        'secondary-housing',
                        'house',
                        'plot',
                        'commercial'
                    ]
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
    public function getCatalog(string $typeObject, CatalogRequest $request): JsonResponse
    {
        $objectType = ObjectTypeEnum::getEnumByStringValue($typeObject);

        $path = $request->get('chainUrl');

        $pathParts = explode('/', ltrim(
            string: $path,
            characters: '/'
        ));

        $objects = $this->catalogService->getObjectCatalog(
            getSecondaryHousingDto: new GetSecondaryHousingDto(
                objectType: $objectType,
                pathParts: $pathParts,
                filters: $request->toFilterDto(),
                sortType: $request->enum('sort', SortFilterEnum::class)
            ),
            rent: $request->boolean('rent'),
            page: $request->integer('page', 1),
            perPage: $request->integer('perPage', 32),
            locationObjectDto: !is_null($request->get('location')) ? new LocationObjectDto(
                latitude: $request->float('location.center.latitude'),
                longitude: $request->float('location.center.longitude'),
                radius: $request->float('location.radius'),
            ) : null
        );

        $categories = $this->catalogService->getCategoriesByPath($pathParts);

        $typeDto = $this->typeService->getTypeByEnum($objectType);

        $data = new CatalogDto(
            type: $typeDto,
            breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbs(ObjectTypeEnum::SECONDARY, $pathParts),
            objectList: $objects->items(),
            total: $objects->total(),
            page: $objects->currentPage(),
            perPage: $objects->perPage(),
            categories: $categories,
        );

        return $this->successResponse(new CatalogResource($data));
    }

    /**
     * Получить детальную информацию о жилом комплексе и его объекты
     *
     * @param string $complexCode
     * @return JsonResponse
     */
    #[OA\Post(
        path: '/api/v1/catalog/new-buildings/{complexCode}',
        description: 'Получить детальную информацию о жилом комплексе и его объекты',
        tags: ['Catalog'],
        parameters: [
            new OA\Parameter(
                name: 'complexCode',
                description: 'код ЖК',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'string'
                )
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Success',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            ref: "#/components/schemas/NewBuildingComplexDetailResource"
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
    public function getNewBuildingComplexDetail(string $complexCode): JsonResponse
    {

        $newBuilding = $this->catalogService->getNewBuildingComplex($complexCode);

        $objects = $this->catalogService->getObjectsByNewBuildingId($newBuilding->id);

        $gallery = [];

        $characteristics = $this->catalogService->getComplexCharacteristics($newBuilding->id);

        $data = new NewBuildingComplexDetailDTO(
            breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbsComplex(
                ObjectTypeEnum::NEW_BUILDING,
                [$complexCode],
                $newBuilding->name,
                $newBuilding->code
            ),
            complex: $newBuilding,
            characteristics: $characteristics,
            gallery: $gallery,
            objects: $objects
        );

        return $this->successResponse(new NewBuildingComplexDetailResource($data));
    }

    #[OA\Post(
        path: '/api/v1/catalog/{objectType}/{object}',
        description: 'Получение объекта',
        tags: ['Catalog'],
        parameters: [
            new OA\Parameter(
                name: 'objectType',
                description: 'Тип объекта',
                in: 'path',
                required: false,
                schema: new OA\Schema(
                    type: 'string'
                ),
                example: 'new-building',
            ),
            new OA\Parameter(
                name: 'object',
                description: 'код объекта',
                in: 'path',
                required: false,
                schema: new OA\Schema(
                    type: 'string'
                ),
                example: 'kvartira-1-odnokomnatnaia-v-zk-testovyi-odin',
            ),
            new OA\Parameter(
                name: 'chainUrl',
                description: 'только для объекта ЖК',
                in: 'query',
                required: false,
                schema: new OA\Schema(
                    type: 'string',
                    default: null
                ),
                example: 'complexes',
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
                            ref: "#/components/schemas/ObjectPageDetailResource"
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
    public function getObject(string $objectType, string $codeObject, CatalogRequest $request)
    {
        $path = $request->get('chainUrl');

        $pathParts = explode('/', ltrim($path, '/'));

        $objectType = ObjectTypeEnum::getEnumByStringValue($objectType);

        $response = $this->catalogService->getObjectDetailPage($objectType, $codeObject, $pathParts);

        return $this->successResponse(ObjectPageDetailResource::make($response));
    }

    #[OA\Get(
        path: '/api/v1/info/similar',
        description: 'Получение списка похожих объектов по заданному SEO и типу объекта.',
        summary: 'Получение похожих объектов',
        tags: ['Filter'],
        parameters: [
            new OA\Parameter(
                name: 'objectUrl',
                description: 'SEO объекта',
                in: 'query',
                required: true,
                schema: new OA\Schema(
                    type: 'string'
                ),
                example: 'kvartira-studiia-zk-v-zk-testovyi-odin',
            ),
            new OA\Parameter(
                name: 'type',
                description: 'Тип сортировки',
                in: 'query',
                required: true,
                schema: new OA\Schema(
                    type: 'string',
                    enum: [
                        'min_area', 'price'
                    ]
                ),
                example: 'min_area',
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
                            ref: "#/components/schemas/SimmilarObjectResource"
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
    public function getSimilar(GetSimilarRequest $request): JsonResponse
    {
        $similarObjects = $this->catalogService->getSimilarObjects(
            objectSeoUrl: $request->get('objectUrl'),
            type: $request->get('type')
        );

        return $this->successResponse(SimmilarObjectResource::collection($similarObjects));
    }

}
