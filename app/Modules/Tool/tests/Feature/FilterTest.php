<?php

namespace App\Modules\Tool\tests\Feature;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use Tests\TestCase;

class FilterTest extends TestCase
{
    public function testGetFilters(): void
    {
        $response = $this->get(route('filter.get', [
            'objectType' => ObjectTypeEnum::SECONDARY->getStringValue(),
            'chainUrl' => 'kvartiua'
        ]));

        $response->assertOk();
    }
}
