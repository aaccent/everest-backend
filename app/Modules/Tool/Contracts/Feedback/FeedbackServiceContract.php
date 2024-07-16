<?php

namespace App\Modules\Tool\Contracts\Feedback;

use App\Modules\Tool\Dto\SendFeedBackDto;

interface FeedbackServiceContract
{
    public function send(SendFeedBackDto $feedbackDto): void;
}
