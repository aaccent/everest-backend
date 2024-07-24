<?php

namespace App\Modules\Tool\tests\Feature;

use Tests\TestCase;

class ContentTest extends TestCase
{
    public function testGetNewBuildingHomePage(): void
    {
        $response = $this->get(route('info.get-new-buildings'));

        $response->assertOk();
    }

    public function testGetNewObjects(): void
    {
        $response = $this->get(route('info.get-new-objects'));

        $response->assertOk();
    }
}
