<?php

namespace App\Modules\Tool\tests\Feature;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Enum\CustomFieldTypeEnum;
use App\Modules\Tool\Models\CustomField\CustomField;
use Tests\TestCase;

class FilterTest extends TestCase
{
    public function testGetFilters(): void
    {
        $response = $this->get(route('filter.get', ObjectTypeEnum::SECONDARY->getStringValue()));

        $response->assertOk();
    }
}
