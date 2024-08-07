<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

use DateTime;

class ObjectComplexToDetailDTO
{
    /**
     * @param int $id
     * @param string $title
     * @param ?string $h1
     * @param string $seo_url
     * @param string $name
     * @param float $min_area
     * @param string $type_object
     * @param string $description
     * @param float $price_discount
     * @param ?int $user_id
     * @param string $main_img_path
     * @param bool $on_home_page
     * @param string $deal_type
     * @param bool $short_term_rent
     * @param ?DateTime $publication_time
     * @param ?string $address
     * @param ?string $text
     * @param float $price
     * @param ?float $price_per_metre
     * @param string $house_number
     * @param string $section
     * @param DateTime $created_at
     * @param DateTime $updated_at
     */
    public function __construct(
        public int $id,
        public string $title,
        public ?string $h1,
        public string $seo_url,
        public string    $name,
        public float     $min_area,
        public string    $type_object,
        public string    $description,
        public float     $price_discount,
        public ?int      $user_id,
        public string    $main_img_path,
        public bool      $on_home_page,
        public string    $deal_type,
        public bool      $short_term_rent,
        public ?DateTime $publication_time,
        public ?string   $address,
        public ?string   $text,
        public float     $price,
        public ?float    $price_per_metre,
        public string    $house_number,
        public string    $section,
        public DateTime  $created_at,
        public DateTime  $updated_at
    ) {}
}
