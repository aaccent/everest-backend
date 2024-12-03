<?php

namespace App\Modules\Tool\Dto\Banner;

use Carbon\Carbon;

class NewBuildingBannerDto
{
    /**
     * @param int $id
     * @param string $name
     * @param string $code
     * @param string $main_img
     * @param string|null $address
     * @param string $description
     * @param string|null $developer_logo
     * @param string $presentation_link
     */
    public function __construct(
        public int     $id,
        public string  $name,
        public string  $code,
        public Carbon  $status,
        public string  $main_img,
        public ?string $address,
        public string  $description,
        public ?string $developer_logo,
        public string  $presentation_link,
        public ?float  $minPrice,
        public ?array  $tags = null,
    )
    {
    }
}
