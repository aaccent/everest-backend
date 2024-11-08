<?php

namespace App\Modules\Tool\tests\Feature;


use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use App\Modules\Tool\Models\Contact\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationTest extends TestCase
{
    use RefreshDatabase;  // Ensures a fresh database state before each test

    public function testGetCitiesWithIsOffice(): void
    {
        $this->withExceptionHandling();

        $country = Country::factory()->create();
        $city = City::factory()->create(['country_id' => $country->id]);

        Contact::factory()->create(['city_id' => $city->id]);

        $response = $this->postJson(route('location.get-cities', [
            'countryId' => $country->id,
        ]), [
            'isOffice' => true,
        ]);

        $response->assertOk();
        $response->assertJson([
            'data' => [
                'id' => $country->id,
                'name' => $country->name,
                'slug' => $country->slug,
                'cities' => [
                    [
                        'id' => $city->id,
                        'name' => $city->name,
                        'latitude' => $city->latitude,
                        'longitude' => $city->longitude,
                    ]
                ]
            ],
            'message' => 'Успех',
        ]);
    }

    public function testIfCountryDoesNotExist(): void
    {
        $this->withExceptionHandling();

        $country = Country::factory()->create();
        $countryId = $country->id + 1; // Country ID that doesn't exist

        $response = $this->postJson(route('location.get-cities', [
            'countryId' => $countryId,
        ]), [
            'isOffice' => true,
        ]);

        $response->assertStatus(500);
    }
    public function testIfCountryDoesNotHaveCities(): void
    {
        $this->withExceptionHandling();

        $country = Country::factory()->create();
        $countryId = $country->id + 1;
        $city = City::factory()->create(['country_id' =>$country->id]);
        Contact::factory()->create(['city_id' => $city->id]);

        $response = $this->postJson(route('location.get-cities', [
            'countryId' => $countryId,
        ]), [
            'isOffice' => true,
        ]);

        $response->assertStatus(500);
    }
}
