<?php

namespace App\Modules\Catalog\Http\Controllers\Categories;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Contracts\ComplexServiceContract;
use App\Modules\Catalog\Contracts\Type\TypeServiceContract;
use App\Modules\Catalog\Dto\CatalogComplexesDto;
use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Dto\GetObjectsToCatalogDto;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailObjectsResponseDto;
use App\Modules\Catalog\Dto\Object\GetNewBuildingComplexDetailObjectDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingComplexDetailDTO;
use App\Modules\Catalog\Enums\ObjectSortEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\BreadcrumbHelper;
use App\Modules\Catalog\Http\Requests\CatalogRequest;
use App\Modules\Catalog\Http\Requests\GetComplexBuildingProgressRequest;
use App\Modules\Catalog\Http\Requests\GetComplexObjectsRequest;
use App\Modules\Catalog\Http\Requests\GetNewBuildingComplexDetailLayoutTypesRequest;
use App\Modules\Catalog\Http\Requests\GetRentOneDayObjectsRequest;
use App\Modules\Catalog\Http\Requests\GetSimilarRequest;
use App\Modules\Catalog\Http\Resources\CatalogResource;
use App\Modules\Catalog\Http\Resources\Category\CategoryRentSaleResource;
use App\Modules\Catalog\Http\Resources\Category\CategoryResource;
use App\Modules\Catalog\Http\Resources\GetRentOneDayObjectsResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\GetNewBuildingComplexDetailBuildingProgressDateResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\GetNewBuildingComplexDetailBuildingProgressResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\ComplexDetailResource;
use App\Modules\Catalog\Http\Resources\NewBuildingComplex\NewBuildingComplexResource;
use App\Modules\Catalog\Http\Resources\Object\GetNewBuildingComplexDetailObjectsResource;
use App\Modules\Catalog\Http\Resources\Object\ObjectPageDetailResource;
use App\Modules\Catalog\Http\Resources\Object\SimmilarObjectResource;
use App\Modules\Catalog\Http\Resources\ObjectResource;
use App\Modules\Catalog\Http\Resources\Type\TypeResource;
use App\Modules\Catalog\Models\Complex\Complex;
use App\Modules\Location\Dto\LocationObjectDto;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use App\Modules\Tool\Http\Resources\CustomPaginatorResource;
use Exception;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class CategoryController extends Controller
{
    public function __construct(
        public CatalogServiceContract $catalogService,
        public TypeServiceContract    $typeService,
        public ComplexServiceContract $newBuildingService,
    )
    {
    }

    /**
     * Получение всех категорий с их подкатегориями
     *
     * @param ObjectDealTypeEnum|null $dealType
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    #[OA\Get(
        path: '/api/v1/category',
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
    public function getAllCategories(): JsonResponse
    {
        $objects = $this->catalogService->getAllCategories();

        return $this->successResponse(TypeResource::collection($objects));
    }

    /**
     * Получить все объекты ЖК (complexes)
     *
     * @param CatalogRequest $request
     * @return JsonResponse
     */
    #[OA\Post(
        path: '/api/v1/catalog/complexes',
        description: 'Получить все объеты ЖК (complexes)',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'sort',
                        description: 'Порядок сортировки объектов',
                        type: 'string',
                        enum: ['popularity', 'price', 'area']
                    ),
                    new OA\Property(
                        property: 'perPage',
                        description: 'Количество объектов на страницу',
                        type: 'integer',
                        default: 20
                    ),
                    new OA\Property(
                        property: 'page',
                        description: 'Номер страницы для получения',
                        type: 'integer',
                        default: 1
                    ),
                    new OA\Property(
                        property: 'location',
                        properties: [
                            new OA\Property(
                                property: 'center',
                                properties: [
                                    new OA\Property(
                                        property: 'latitude',
                                        description: 'Широта',
                                        type: 'number',
                                        format: 'float'
                                    ),
                                    new OA\Property(
                                        property: 'longitude',
                                        description: 'Долгота',
                                        type: 'number',
                                        format: 'float'
                                    ),
                                ],
                                type: 'object'
                            ),
                            new OA\Property(
                                property: 'radius',
                                description: 'Радиус в метрах',
                                type: 'number',
                                format: 'float'
                            ),
                        ],
                        type: 'object'
                    ),
                ],
                type: 'object'
            )
        ),
        tags: ['Catalog'],
        parameters: [
            new OA\Parameter(
                name: 'chainUrl',
                description: 'ссылка',
                in: 'query',
                required: false,
                schema: new OA\Schema(
                    type: 'string',
                    default: 'complexes',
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
                            ref: "#/components/schemas/NewBuildingComplexResource"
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
    public function getComplexes(CatalogRequest $request): JsonResponse
    {
        $path = $request->get('chainUrl');

        $pathParts = explode('/', ltrim(
            string: $path,
            characters: '/'
        ));

        $sort = $request->enum('sort', SortFilterEnum::class);

        $categories = $this->catalogService->getCategoriesByPathNewBuildings(
            $pathParts,
            $sort,
            $request->toFilterDto(),
            !is_null($request->get('location')) ? new LocationObjectDto(
                latitude: $request->float('location.center.latitude'),
                longitude: $request->float('location.center.longitude'),
                radius: $request->float('location.radius')
            ) : null,
            page: $request->integer('page', 1),
            perPage: $request->integer('perPage', 32)
        );

        $typeDto = $this->typeService->getTypeByEnum(ObjectTypeEnum::NEW_BUILDING);

        $dataComplexes = new CatalogComplexesDto(
            type: $typeDto,
            breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbs(ObjectTypeEnum::NEW_BUILDING, $pathParts),
            categories: $categories->items(),
            objects: [],
            paginator: new CustomPaginatorResource($categories)
        );

        return $this->successResponse(new NewBuildingComplexResource($dataComplexes));
    }

    /**
     * @throws Exception
     */
    #[OA\Post(
        path: '/api/v1/catalog/{typeObject}',
        description: 'Получение объектов всех категорий и complexes',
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
                        'new-building',
                        'secondary-housing',
                    ]
                ),
            ),
            new OA\Parameter(
                name: 'new-objects',
                description: 'Получение новинок',
                in: 'query',
                required: false,
                schema: new OA\Schema(
                    type: 'boolean',
                    example: true
                ),
            ),
            new OA\Parameter(
                name: 'dealType',
                description: 'Аренда или покупка',
                in: 'query',
                required: false,
                schema: new OA\Schema(
                    type: 'string',
                    default: null,
                    enum: [
                        'rent',
                        'sale',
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
        // TODO рефакторинг вынести все в sevice
        $objectType = ObjectTypeEnum::getEnumByStringValue($typeObject);

        $path = $request->get('chainUrl');

        $pathParts = explode('/', ltrim(
            string: $path,
            characters: '/'
        ));
        $breadcrumbType = $objectType;
        $dealType = $request->query('dealType');

        $objects = $this->catalogService->getObjectCatalog(
            getObjectsToCatalogDto: new GetObjectsToCatalogDto(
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
            ) : null,
            complexSeo: $request->get('complexSeo'),
            typeOfLayoutId: $request->integer('typeOfLayoutId', null),
            isNewObjects: ($request->has('new-objects') && $request->query('new-objects') === 'true') ? true : false,
            dealType: $dealType
        );

        $categories = $this->catalogService->getCategoriesByPath($pathParts, $objectType, $dealType);

        $typeDto = $this->typeService->getTypeByEnum($objectType);

        $data = new CatalogDto(
            type: $typeDto,
            breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbs($breadcrumbType, $pathParts, $request->get('complexSeo')),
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
        path: '/api/v1/catalog/complexes/{complexCode}',
        description: 'Получить детальную информацию о жилом комплексе и его объекты',
        tags: ['Complex'],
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
    public function getComplexDetail(string $complexCode): JsonResponse
    {
        $complex = $this->catalogService->getComplexBySeo($complexCode);

        $objectCount = $this->catalogService->getObjectsCountByComplexId($complex->id);

        $gallery = [];

        $characteristics = $this->catalogService->getComplexCharacteristics($complex->id);

        $houseNumbers = $this->catalogService->getComplexDetailObjectsHouseNumbers($complexCode);

        $data = new NewBuildingComplexDetailDTO(
            breadcrumbs: BreadcrumbHelper::make()->getBreadcrumbsComplex(
                ObjectTypeEnum::NEW_BUILDING,
                [$complexCode],
                $complex->name,
                $complex->code
            ),
            complex: $complex,
            characteristics: $characteristics,
            gallery: $gallery,
            objectCount: $objectCount,
            houseNumbers: $houseNumbers,
        );

        return $this->successResponse(new ComplexDetailResource($data));
    }

    /**
     * @throws Exception
     */
    #[OA\Post(
        path: '/api/v1/catalog/{objectType}/{object}',
        description: 'Получение детальной объекта',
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
    public function getObject(string $objectType, string $codeObject, CatalogRequest $request): JsonResponse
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
            objectSeoUrl: $request->string('objectUrl'),
            type: $request->string('type')
        );

        return $this->successResponse(SimmilarObjectResource::collection($similarObjects));
    }

    #[OA\Post(
        path: '/api/v1/catalog/complexes/{complexCode}/objects',
        description: 'Получение детальной объекта',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: "#/components/schemas/GetComplexObjectsRequest",
            )
        ),
        tags: ['Complex'],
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
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            ref: "#/components/schemas/GetNewBuildingComplexDetailObjectsResource",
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
    public function getComplexDetailObjects(string $complexSeoUrl, GetComplexObjectsRequest $request): JsonResponse
    {
        $response = $this->catalogService->getNewBuildingComplexDetailObjects(
            new GetNewBuildingComplexDetailObjectDto(
                newBuildingSeoUrl: $complexSeoUrl,
                houseNumber: $request->integer('houseNumber'),
                perPage: $request->integer('perPage', 10),
                page: $request->integer('page', 1),
                objectSortEnum: $request->enum('orderByWord', ObjectSortEnum::class),
                orderBy: $request->string('orderBy', 'asc'),
                filters: $request->toFilterDto(),
            )
        );

        $data = new GetNewBuildingComplexDetailObjectsResponseDto(
            items: $response->items(),
            total: $response->total(),
            perPage: $response->perPage(),
            page: $response->currentPage(),
        );
        return $this->successResponse(new GetNewBuildingComplexDetailObjectsResource($data));
    }

    #[OA\Post(
        path: '/api/v1/catalog/complexes/{complexCode}/layouts',
        description: 'Получение детальной объекта',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: "#/components/schemas/GetNewBuildingComplexDetailLayoutTypesRequest",
            )
        ),
        tags: ['Complex'],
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
                description: 'Ok',
                content: new OA\JsonContent(
                    ref: "#/components/schemas/CustomPaginatorResource"
                )
            ),
        ]
    )]
    public function getComplexDetailLayoutTypes(string $complexSeo, GetNewBuildingComplexDetailLayoutTypesRequest $request): CustomPaginatorResource
    {
        $paginator = $this->newBuildingService->getNewBuildingComplexDetailLayoutTypes(
            complexSeo: $complexSeo,
            perPage: $request->integer('perPage', 50),
            page: $request->integer('page', 1),
            filters: $request->toFilterDto()
        );

        return new CustomPaginatorResource($paginator);
    }

    #[OA\Post(
        path: '/api/v1/catalog/complexes/{complexCode}/building-progress',
        description: 'Получение хода строительства',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: "#/components/schemas/GetComplexBuildingProgressRequest",
            )
        ),
        tags: ['Complex'],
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
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            ref: "#/components/schemas/GetNewBuildingComplexDetailBuildingProgressResource"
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
    public function getComplexDetailBuildingProgress(string $complexSeoUrl, GetComplexBuildingProgressRequest $request): JsonResponse
    {
        $response = $this->catalogService->getNewBuildingComplexDetailBuildingProgress(
            complexSeoUrl: $complexSeoUrl,
            dateFrom: $request->date('dateFrom'),
            dateTo: $request->date('dateTo')
        );

        return $this->successResponse(GetNewBuildingComplexDetailBuildingProgressResource::collection($response));
    }

    #[OA\Get(
        path: '/api/v1/catalog/complexes/{complexCode}/building-progress/date',
        description: 'Получение хода строительства',
        tags: ['Complex'],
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
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            ref: "#/components/schemas/GetNewBuildingComplexDetailBuildingProgressDateResource"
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
    public function getComplexDetailBuildingProgressDate(string $complexSeoUrl): JsonResponse
    {
        $response = $this->catalogService->getNewBuildingComplexDetailBuildingProgressDate($complexSeoUrl);

        return $this->successResponse(new GetNewBuildingComplexDetailBuildingProgressDateResource($response));
    }

    #[OA\Get(
        path: '/api/v1/category/{category_type}',
        description: 'Получение всех категорий по типу',
        tags: ['Catalog'],
        parameters: [
            new OA\Parameter(
                name: 'category_type',
                description: 'ссылка',
                in: 'path',
                required: true,
                allowEmptyValue: false,
                schema: new OA\Schema(
                    type: 'string',
                    default: null,
                    enum: ['sale', 'rent']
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
                                ref: '#/components/schemas/CategoryResource'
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
    public function getCategoriesByType(ObjectDealTypeEnum $dealType): JsonResponse
    {
        $categories = $this->catalogService->getCategoriesByObjectDealType($dealType);

        return $this->successResponse(CategoryRentSaleResource::collection($categories));
    }

    /**
     * @return JsonResponse
     */
    #[OA\Post(
        path: '/api/v1/catalog/rent-one-day',
        description: 'Получение объектов которые типа посуточно',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: "#/components/schemas/GetRentOneDayObjectsRequest",
            )
        ),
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
                            items: new OA\Items(
                                ref: '#/components/schemas/GetRentOneDayObjectsResource'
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
    public function getRentOneDayObjects(GetRentOneDayObjectsRequest $request): JsonResponse
    {
        $objects = $this->catalogService->getRentOneDayObjects(
            perPage: $request->integer('perPage', 32),
            page: $request->integer('page', 1),
            sortType: $request->enum('sort', SortFilterEnum::class),
            filters: $request->toFilterDto()
        );

        return $this->successResponse(new GetRentOneDayObjectsResource($objects));
    }

}
