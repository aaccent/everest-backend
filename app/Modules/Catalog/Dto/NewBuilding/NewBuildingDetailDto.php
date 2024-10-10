<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

class NewBuildingDetailDto
{
    /**
     * @param int $id
     * @param string $name
     * @param string $code
     * @param string $main_img
     * @param string $description
     * @param string $developerLogo
     * @param string $presentationLink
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
        public ?float  $minPrice = null,
    )
    {
    }
}
