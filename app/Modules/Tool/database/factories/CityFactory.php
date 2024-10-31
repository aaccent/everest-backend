<?php

namespace App\Modules\Tool\database\factories;

use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

class CityFactory extends Factory
{
    protected $model = City::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->city(),
            'slug' => $this->faker->unique()->slug(),
            'latitude' => $this->faker->latitude(),
            'longitude' => $this->faker->longitude(),
            'country_id' => Country::factory()
        ];
    }
}
