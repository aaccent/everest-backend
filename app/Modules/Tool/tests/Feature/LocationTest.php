<?php

namespace App\Modules\Tool\tests\Feature;


use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use App\Modules\Tool\Models\Contact\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LocationTest extends TestCase
{
    use DatabaseTransactions;


    protected function setUp(): void
    {
        parent::setUp();


        parent::setUp();

        // Create test data
        $this->country = Country::factory()->create();
        $this->city = City::factory()->create(['country_id' => $this->country->id]);
        $this->contact = Contact::factory()->create(['city_id' => $this->city->id]);
    }

    public function testGetCitiesWithIsOffice(): void
    {



        $this->withExceptionHandling();


        $response = $this->postJson(route('location.get-cities', [
            'countryId' => $this->country->id,
        ]), [
            'isOffice' => true,
        ]);

        $response->assertOk();
        $response->assertJson([
            'data' => [
                'id' => $this->country->id,
                'name' => $this->country->name,
                'slug' => $this->country->slug,
                'cities' => [
                    [
                        'id' =>  $this->city->id,
                        'name' =>  $this->city->name,
                        'latitude' =>  $this->city->latitude,
                        'longitude' =>  $this->city->longitude,
                    ]
                ]
            ],
            'message' => 'Успех',
        ]);

    }

    public function testIfCountryDoesNotExist(): void
    {
        $this->withExceptionHandling();


        $countryId = $this->country->id + 1;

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

        $countryId =  $this->country->id + 1;

        $response = $this->postJson(route('location.get-cities', [
            'countryId' => $countryId,
        ]), [
            'isOffice' => true,
        ]);

        $response->assertStatus(500);
    }
}
