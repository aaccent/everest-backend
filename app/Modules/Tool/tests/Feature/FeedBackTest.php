<?php

namespace App\Modules\Tool\tests\Feature;

use App\Modules\Tool\Models\branch\Branch;
use App\Modules\Tool\Models\Feedback\Feedback;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class FeedBackTest extends TestCase
{
    use DatabaseTransactions;

    public function testSend(): void
    {
        $str = Str::random(11);

        $response = $this->post(route('feedback.send'), [
            'name' => $str,
            'phone' => '2222',
            'text' => 'ллл'
        ]);

        $response->assertOk();

        $this->assertDatabaseHas((new Feedback())->getTable(), [
            'name' => $str
        ]);
    }

    public function testGetBranchs()
    {
        $str = Str::random(11);

        Branch::query()
            ->create([
                'name' => $str,
                'latitude' => 1,
                'longitude' => 2,
            ]);

        $response = $this->get(route('feedback.get'));

        $response->assertOk();

        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'name',
                    'latitude',
                    'longitude'
                ]
            ],
            'message'
        ]);
    }
}
