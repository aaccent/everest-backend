<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

class NewBuildingDetailDto
{
    /**
     * @param int $id
     * @param string $name
     * @param string|null $h1
     * @param string|null $address
     * @param string|null $title
     * @param string|null $text
     * @param string $code
     * @param string $main_img
     * @param string $description
     * @param string $developerLogo
     * @param string $presentationLink
     * @param string $latitude
     * @param string $longitude
     * @param float|null $minPrice
     * @param string|null $status
     */
    public function __construct(
        public int     $id,
        public string  $name,
        public ?string $h1,
        public ?string $address,
        public ?string $title,
        public ?string $text,
        public string  $code,
        public string  $main_img,
        public string  $description,
        public string  $developerLogo,
        public string  $presentationLink,
        public string  $latitude,
        public string  $longitude,
        public ?array   $gallery,
        public ?float  $minPrice = null,
        public ?float  $minArea = null,
        public ?float  $maxArea = null,
        public ?string $status = null,
        public ?string $genPlanImg = null,
    )
    {
    }
}
