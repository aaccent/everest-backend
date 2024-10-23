<?php

namespace App\Modules\Tool\Contracts\Contact;

interface ContactRepositoryContact
{
    /**
     * @param int $cityId
     * @return array
     */
    public function getContactByCity(int $cityId): array;
}
