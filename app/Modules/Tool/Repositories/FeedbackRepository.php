<?php

namespace App\Modules\Tool\Repositories;

use App\Modules\Tool\Contracts\Feedback\FeedbackRepositoryContract;
use App\Modules\Tool\Dto\FeedBack\BranchDto;
use App\Modules\Tool\Dto\FeedBack\SendFeedBackDto;
use App\Modules\Tool\Models\branch\Branch;
use App\Modules\Tool\Models\Feedback\Feedback;
use Carbon\Carbon;

class FeedbackRepository implements FeedbackRepositoryContract
{
    public function send(SendFeedBackDto $feedbackDto): void
    {
        Feedback::query()
            ->create([
                'name' => $feedbackDto->name,
                'phone' => $feedbackDto->phone,
                'time' => $feedbackDto->time,
                'url' => $feedbackDto->url,
            ]);
    }

    /**
     * @return array<BranchDto>
     */
    public function getBranchs(): array
    {
        return Branch::query()
            ->get()
            ->map(function (Branch $branch) {
                return $branch->toDto();
            })
            ->toArray();
    }
}
