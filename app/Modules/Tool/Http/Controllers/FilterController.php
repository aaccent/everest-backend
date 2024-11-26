<?php

namespace App\Modules\Tool\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Filter\Contracts\Filter\FilterServiceContract;
use App\Modules\Filter\Http\Requests\MainFilterRequest;
use App\Modules\Tool\Dto\FilterDto;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use App\Modules\Tool\Http\Requests\FilterRequest;
use App\Modules\Tool\Http\Resources\CustomFieldResource;
use App\Modules\Tool\Http\Resources\FilterResource;
use App\Modules\Tool\Http\Resources\SortResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class FilterController extends Controller
{
    public function __construct(
        private FilterServiceContract $filterService,
    )
    {
    }

    #[OA\Get(
        path: '/api/v1/filter/{objectType}',
        description: 'Получение фильтров',
        tags: ['Filter'],
        parameters: [
            new OA\Parameter(
                name: 'objectType',
                description: 'Тип объекта',
                in: 'path',
                schema: new OA\Schema(
                    type: 'string',
                    enum: [
                        'new-building',
                        'secondary-housing',
                        'house',
                        'plot',
                        'commercial',
                        'rent',
                    ],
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
                            ref: "#/components/schemas/FilterResource"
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
    public function getFilters(string $objectTypeEnum, FilterRequest $request): JsonResponse
    {
        $type = ObjectTypeEnum::getEnumByStringValue($objectTypeEnum);

        $path = $request->get('chainUrl');

        $pathParts = explode('/', ltrim(
            string: $path,
            characters: '/'
        ));

        $response = new FilterDto(
            filters: $this->filterService->getFilters($type, $pathParts, $request->get('complexId', null)),
            sorts: SortFilterEnum::cases(),
        );

        return $this->successResponse(new FilterResource($response));
    }

    #[OA\Get(
        path: '/api/v1/filter/{objectType}/main',
        description: 'Получение основыных фильтров ',
        tags: ['Filter'],
        parameters: [
            new OA\Parameter(
                name: 'objectType',
                description: 'Тип объекта',
                in: 'path',
                schema: new OA\Schema(
                    type: 'string',
                    enum: [
                        'new-building',
                        'secondary-housing',
                        'house',
                        'plot',
                        'commercial'
                    ],
                )
            ),
            new OA\Parameter(
                name: 'complexId',
                in: 'query',
                schema: new OA\Schema(
                    type: 'integer',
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
                            ref: "#/components/schemas/FilterResource"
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
    public function getMainFilters(string $objectTypeEnum, MainFilterRequest $request)
    {
        $type = ObjectTypeEnum::getEnumByStringValue($objectTypeEnum);

        $response = new FilterDto(
            filters: $this->filterService->getMainFilters($type, $request->get('complexId')),
            sorts: SortFilterEnum::cases(),
        );

        return $this->successResponse([
            'filters' => CustomFieldResource::collection($response->filters),
            'sorts' => SortResource::collection($response->sorts),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/filter/complex',
        description: 'Получение фильтров ЖК',
        tags: ['Filter'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            ref: "#/components/schemas/FilterResource"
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
    public function getComplexFilters()
    {
        $response = new FilterDto(
            filters: $this->filterService->getComplexFilters(),
            sorts: SortFilterEnum::cases(),
        );

        return $this->successResponse(new FilterResource($response));
    }

    #[OA\Get(
        path: '/api/v1/filter/complex/main',
        description: 'Получение быстрых фильтров жк.',
        tags: ['Filter'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            ref: "#/components/schemas/CustomFieldResource"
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
    public function getComplexDetailFilters()
    {
        $response = $this->filterService->getComplexDetailFilters();

        return $this->successResponse(CustomFieldResource::collection($response));
    }

    #[OA\Get(
        path: '/api/v1/filter/',
        description: 'Получение фильтров по slugs ',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
               properties: [
                    new OA\Property(
                        property: 'slugs',
                        description: 'slugs',
                        type: 'array'
                    ),
                ]
            )
        ),
        tags: ['Filter'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            ref: "#/components/schemas/FilterResource"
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
    public function getFilterBySlug(Request $request): JsonResponse
    {
        $response = $this->filterService->getFilterBySlug(
            $request->get('slugs')
        );

        return $this->successResponse($response);
    }
}
