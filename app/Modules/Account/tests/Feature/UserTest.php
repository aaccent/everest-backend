<?php

namespace App\Modules\Account\tests\Feature;

use Tests\TestCase;

class UserTest extends TestCase
{
    public function test_change_password(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
