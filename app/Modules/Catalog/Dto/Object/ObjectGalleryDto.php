<?php

namespace App\Modules\Catalog\Dto\Object;

class ObjectGalleryDto
{
    public function __construct(
        public string $imagePath,
        public int    $objectId,
    )
    {
    }
}
