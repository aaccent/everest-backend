<?php

namespace App\Modules\Tool\Dto\FeedBack;

class SendFeedBackDto
{
    public function __construct(
        public string $name,
        public string $phone,
        public string $time,
        public string $url,
    )
    {
    }
}
