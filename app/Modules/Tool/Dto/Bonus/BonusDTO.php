<?php

namespace App\Modules\Tool\Dto\Bonus;

class BonusDTO
{
    /**
     * @param int $id
     * @param string $photoUrl
     * @param string $title
     * @param string $text
     */
    public function __construct(
        public int $id,
        public string $photoUrl,
        public string $title,
        public string $text
    ) {
    }
}
