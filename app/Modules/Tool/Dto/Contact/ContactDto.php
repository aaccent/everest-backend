<?php

namespace App\Modules\Tool\Dto\Contact;

use App\Modules\Location\Dto\CityDto;

class ContactDto
{
    public function __construct(
        public string $id,
        public string $address,
        public string $email,
        public string $phone,
        public string|null $photo,
        public string $work_week_day_from,
        public string $work_week_day_to,
        public string $work_time_from,
        public string $work_time_to,
        public float  $latitude,
        public float  $longitude,
        public CityDto $city
    )
    {
    }
}
