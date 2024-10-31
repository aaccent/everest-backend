<?php

namespace App\Modules\Tool\database\seeders;
use App\Modules\Location\Models\City\City;
use App\Modules\Tool\Models\Contact\Contact;
use Illuminate\Database\Seeder;
class ContactSeeder extends Seeder
{
    public function run(): void
    {

        $cityId = City::where('name', 'Абакан')->pluck('id')->first();

        $offices = [

            [
                'address' => 'Абакан Кирова 97',
                'email' => 'realteverest@bk.ru',
                'phone' => '7 3902 313-393',
                'work_week_day_from' => 'Понедельник',
                'work_week_day_to' => 'Пятница',
                'work_time_from' => '9:00',
                'work_time_to' => '18:00',
                'longitude' => '91.439683',
                'latitude' => '53.726953',
                'city_id' => $cityId
            ],

            [
                'address' => 'Абакан Торосова 15',
                'email' => 'realteverest@bk.ru',
                'phone' => '7 3902 313-393',
                'work_week_day_from' => 'Понедельник',
                'work_week_day_to' => 'Пятница',
                'work_time_from' => '9:00',
                'work_time_to' => '18:00',
                'longitude' => '91.421852',
                'latitude' => '53.741425',
                'city_id' => $cityId
            ],
        ];

        Contact::insert($offices);

    }
}
