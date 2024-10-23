<?php

namespace App\Modules\Tool\Contracts\Contact;

interface ContactServiceContract
{
    /**
     * @param int $cityId
     * @return array
     */
    public function getContactByCity(int $cityId): array;
}
