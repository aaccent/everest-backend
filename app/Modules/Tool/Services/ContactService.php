<?php

namespace App\Modules\Tool\Services;

use App\Modules\Tool\Contracts\Contact\ContactRepositoryContact;
use App\Modules\Tool\Contracts\Contact\ContactServiceContract;
use App\Modules\Tool\Dto\Contact\ContactDto;

class ContactService implements ContactServiceContract
{
    public function __construct(
        public ContactRepositoryContact $contactRepository,

    )
    {
    }

    /**
     * @param int $citytId
     * @return array<ContactDto>
     */
    public function getContactByCity(int $citytId): array
    {
        return $this->contactRepository->getContactByCity($citytId);
    }
}
