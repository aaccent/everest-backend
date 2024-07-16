<?php

namespace App\Modules\Tool\Dto;

class SendFeedBackDto
{
    public function __construct(
        public string $name,
        public string $phone,
        public string $text,
    )
    {
    }
}
