<?php

namespace App\Modules\Account\tests\Feature;

use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function test_authorization(): void
    {
        $response = $this->post(route('account.auth.authentication'));

        $response->assertStatus(200);
    }

    public function test_logout(): void
    {
        $response = $this->post(route('account.auth.logout'));

        $response->assertStatus(200);
    }

    public function test_registration(): void
    {
        $response = $this->post(route('account.auth.registration'));

        $response->assertStatus(200);
    }
}
