<?php

namespace App\Modules\Tool\Services;

use App\Modules\Tool\Contracts\Feedback\FeedbackRepositoryContract;
use App\Modules\Tool\Contracts\Feedback\FeedbackServiceContract;
use App\Modules\Tool\Dto\SendFeedBackDto;

class FeedbackService implements FeedbackServiceContract
{
    public function __construct(
        public FeedbackRepositoryContract $feedbackRepository,
    )
    {
    }

    public function send(SendFeedBackDto $feedbackDto): void
    {
        $this->feedbackRepository->send($feedbackDto);
    }
}
