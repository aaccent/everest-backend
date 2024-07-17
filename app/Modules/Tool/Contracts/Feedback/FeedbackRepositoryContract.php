<?php

namespace App\Modules\Tool\Contracts\Feedback;

use App\Modules\Tool\Dto\FeedBack\BranchDto;
use App\Modules\Tool\Dto\FeedBack\SendFeedBackDto;

interface FeedbackRepositoryContract
{
    public function send(SendFeedBackDto $feedbackDto): void;

    /**
     * @return array<BranchDto>
     */
    public function getBranchs(): array;
}
