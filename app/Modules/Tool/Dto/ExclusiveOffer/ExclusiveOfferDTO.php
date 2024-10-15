<?php

namespace App\Modules\Tool\Dto\ExclusiveOffer;

class ExclusiveOfferDTO
{
    /**
     * @param string $title
     * @param ExclusiveOfferItemDTO[] $items
     */
    public function __construct(
        public string $title,
        public array $items
    ) {}
}
