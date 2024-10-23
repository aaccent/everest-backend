<?php

namespace App\Modules\Tool\Contracts\Contact;

use App\Modules\Tool\Dto\Contact\ContactDto;

interface ContactServiceContract
{
    /**
     * @param int $cityId
     * @return array<ContactDto>
     */
    public function getContactByCity(int $cityId): array;
}
