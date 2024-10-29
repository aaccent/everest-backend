<?php

namespace App\Modules\Tool\database\factories;

use App\Modules\Location\Models\Country\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

class CountryFactory extends Factory
{
    protected $model = Country::class;
    public function definition(): array
    {
        return [
            'name' => $this->faker->country(),
            'slug' => $this->faker->slug(),
        ];
    }
}
