<?php

namespace App\Modules\Tool\Dto\Bonus;

class BonusDTO
{
    /**
     * @param int $id
     * @param string $photoPath
     * @param string $title
     * @param string $text
     */
    public function __construct(
        public int    $id,
        public string $photoPath,
        public string $title,
        public string $text
    ) {
    }
}
