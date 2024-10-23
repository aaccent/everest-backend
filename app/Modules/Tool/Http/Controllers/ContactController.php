<?php

namespace App\Modules\Tool\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tool\Contracts\Contact\ContactServiceContract;
use App\Modules\Tool\Http\Resources\ContactResource;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class ContactController extends Controller
{

    public function __construct( public ContactServiceContract $contactService )
    {
    }

    #[OA\Get(
        path: '/api/v1/contacts/{cityId}',
        description: 'Получение офисов по городу',
        tags: ['Contacts'],
        parameters: [
            new OA\Parameter(
                name: 'cityId',
                description: 'id города',
                in: 'path',
                example: '1'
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
                                ref: '#/components/schemas/ContactResource'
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
    public function getContactByCity(int $cityId): JsonResponse
    {
        $response =  $this->contactService->getContactByCity($cityId);

        return $this->successResponse(ContactResource::collection($response));

    }
}
