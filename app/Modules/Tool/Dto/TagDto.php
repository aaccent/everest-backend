<?php

namespace App\Modules\Tool\Dto;

class TagDto
{
    public function __construct(
        public int    $id,
        public string $name,
    )
    {
    }
}
