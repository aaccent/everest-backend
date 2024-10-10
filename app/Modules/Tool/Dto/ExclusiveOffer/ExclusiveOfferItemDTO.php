<?php

namespace App\Modules\Tool\Dto\ExclusiveOffer;

class ExclusiveOfferItemDTO
{
    /**
     * @param int $id
     * @param string $title
     * @param string $text
     */
    public function __construct(
        public int $id,
        public string $title,
        public string $text
    ) {}
}
