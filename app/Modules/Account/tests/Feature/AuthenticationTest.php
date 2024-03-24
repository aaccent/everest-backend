<?php

namespace App\Modules\Account\tests\Feature;

use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function test_authorization(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_logout(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
