<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

use App\Modules\Catalog\Dto\ObjectDto;

class NewBuildingDto
{
    /**
     * @param int $id
     * @param string $name
     * @param string $code
     * @param string $main_img
     * @param string $description
     * @param string|null $developer_logo
     * @param string $presentation_link
     * @param ObjectDto[] $objects
     * @param array|null $tags
     * @param string|null $status
     * @param float|null $latitude
     * @param float|null $longitude
     */
    public function __construct(
        public int     $id,
        public string  $name,
        public string  $code,
        public string  $main_img,
        public string  $description,
        public ?string $developer_logo,
        public string  $presentation_link,
        public array   $objects,
        public ?array  $tags = null,
        public ?string $status = null,
        public ?float  $latitude = null,
        public ?float  $longitude = null,
        public ?float  $minPrice = null,
    )
    {
    }
}
