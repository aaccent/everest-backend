<?php

namespace App\Modules\Tool\Contracts\Feedback;

use App\Modules\Tool\Dto\SendFeedBackDto;

interface FeedbackRepositoryContract
{
    public function send(SendFeedBackDto $feedbackDto): void;
}
