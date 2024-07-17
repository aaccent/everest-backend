<?php

namespace App\Modules\Tool\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tool\Contracts\Feedback\FeedbackServiceContract;
use App\Modules\Tool\Dto\FeedBack\SendFeedBackDto;
use App\Modules\Tool\Http\Requests\SendFeedBackRequest;
use Illuminate\Http\JsonResponse;

class FeedBackController extends Controller
{
    public function __construct(
        public FeedbackServiceContract $feedbackService,
    )
    {
    }

    public function send(SendFeedBackRequest $request): JsonResponse
    {
        $this->feedbackService->send(new SendFeedBackDto(
                name: $request->string('name'),
                phone: $request->string('phone'),
                text: $request->string('text'),
            )
        );

        return $this->successResponse(
            message: 'Заявка отправлена'
        );
    }

    public function getBranch(): JsonResponse
    {
        $response = $this->feedbackService->getBranchs();

//        TODO: сделать Resource
        return $this->successResponse($response);
    }
}
