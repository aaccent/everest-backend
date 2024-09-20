<?php

namespace App\Modules\Location\database\seeders;

use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $country = Country::query()
            ->create([
                'name' => 'Россия',
                'slug' => 'russia'
            ]);

        City::query()
            ->create([
                'name' => 'Абакан',
                'slug' => 'abakan',
                'latitude' => 53.72,
                'longitude' => 91.43,
                'country_id' => $country->id
            ]);
    }
}
