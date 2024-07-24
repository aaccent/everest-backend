<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

class NewBuildingDto
{
    public function __construct(
        public int $id,
        public string $name,
        public string $code,
        public string $main_img,
        public string $description,
        public string $developer_logo,
        public string $presentation_link,
        public array $objects
    ) {}
}
