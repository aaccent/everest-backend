<?php

namespace App\Modules\Tool\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tool\Contracts\Feedback\FeedbackServiceContract;
use App\Modules\Tool\Dto\FeedBack\SendFeedBackDto;
use App\Modules\Tool\Http\Requests\SendFeedBackRequest;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class FeedBackController extends Controller
{
    public function __construct(
        public FeedbackServiceContract $feedbackService,
    )
    {
    }

    #[OA\Post(
        path: '/api/v1/feedback/',
        description: 'Отправка ',
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                ref: "#/components/schemas/SendFeedBackRequest",
            )
        ),
        tags: ['FeedBack'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ok',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            example: []
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            default: 'Заявка отправлена'
                        ),
                    ]
                )
            ),
        ]
    )]
    public function send(SendFeedBackRequest $request): JsonResponse
    {
        $this->feedbackService->send(new SendFeedBackDto(
                name: $request->string('name'),
                phone: $request->string('phone'),
                time: $request->string('time'),
                url: $request->string('url') ?? $request->url,
            )
        );

        return $this->successResponse(
            message: 'Заявка отправлена'
        );
    }

    #[OA\Get(
        path: '/api/v1/feedback/',
        description: 'Получение вторички',
        tags: ['FeedBack'],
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
                                properties: [
                                    new OA\Property(
                                        property: 'name',
                                        type: 'string',
                                    ),
                                    new OA\Property(
                                        property: 'latitude',
                                        type: 'float',
                                    ),
                                    new OA\Property(
                                        property: 'longitude',
                                        type: 'float',
                                    ),
                                ]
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
    public function getBranch(): JsonResponse
    {
        $response = $this->feedbackService->getBranchs();

//        TODO: сделать Resource
        return $this->successResponse($response);
    }
}
