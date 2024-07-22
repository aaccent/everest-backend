<?php

namespace App\Modules\Tool\Dto\FeedBack;

class BranchDto
{
    public function __construct(
        public string $name,
        public float  $latitude,
        public float  $longitude,
    )
    {
    }
}
