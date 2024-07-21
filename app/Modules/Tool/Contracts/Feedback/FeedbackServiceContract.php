<?php

namespace App\Modules\Tool\Contracts\Feedback;

use App\Modules\Tool\Dto\FeedBack\SendFeedBackDto;

interface FeedbackServiceContract
{
    public function send(SendFeedBackDto $feedbackDto): void;

    public function getBranchs(): array;
}
