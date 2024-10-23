<?php

namespace App\Modules\Tool\Repositories;

use App\Modules\Tool\Contracts\Contact\ContactRepositoryContact;
use App\Modules\Tool\Dto\Contact\ContactDto;
use App\Modules\Location\Dto\CityDto;
use App\Modules\Tool\Models\Contact\Contact;

class ContactRepository implements ContactRepositoryContact
{
    /**
     * @param int $citytId
     * @return array<ContactDto>
     */
    public function getContactByCity(int $citytId): array
    {
        $contacts = Contact::with('city')->where('city_id', $citytId)->get();

        $contacts =  $contacts->map(function ($contact) {
            return new ContactDto(
                id: $contact['id'],
                address: $contact['address'],
                email: $contact['email'],
                phone: $contact['phone'],
                photo: $contact['photo'],
                workWeekDayFrom: $contact['work_week_day_from'],
                workWeekDayTo: $contact['work_week_day_to'],
                workTimeFrom: $contact['work_time_from'],
                workTimeTo: $contact['work_time_to'],
                latitude: $contact['latitude'],
                longitude: $contact['longitude'],
                city: new CityDto(
                    id: $contact['city']['id'],
                    name: $contact['city']['name'],
                    latitude: $contact['city']['latitude'],
                    longitude: $contact['city']['longitude'],
                ),
            );
        })->toArray();

        return $contacts;
    }
}
