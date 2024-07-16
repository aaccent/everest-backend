<?php

namespace App\Modules\Tool\Repositories;

use App\Modules\Tool\Contracts\Feedback\FeedbackRepositoryContract;
use App\Modules\Tool\Dto\SendFeedBackDto;
use App\Modules\Tool\Models\Feedback\Feedback;

class FeedbackRepository implements FeedbackRepositoryContract
{
    public function send(SendFeedBackDto $feedbackDto): void
    {
        Feedback::query()
            ->create([
                'name' => $feedbackDto->name,
                'phone' => $feedbackDto->phone,
                'text' => $feedbackDto->text,
            ]);
    }
}
