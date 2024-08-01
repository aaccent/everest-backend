<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Dto\Object\ObjectDetailDto;

class ObjectDetailPageDto
{
    public function __construct(
        public array           $breadcrumbs,
        public ObjectDetailDto $object,
        public array           $gallery,
        public array           $characteristics,

    )
    {
    }
}
