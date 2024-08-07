<?php

namespace App\Modules\Catalog\tests\Unit;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\BreadcrumbHelper;
use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BreadcrumbTest extends TestCase
{
    use DatabaseTransactions;

    public function testBreadcrumbWithObject()
    {
        $breadCrumb = app(BreadcrumbHelper::class);

        $object = ObjectModel::query()
            ->where('type_object', ObjectTypeEnum::SECONDARY)
            ->first()
            ->toDto();

        $response = $breadCrumb->getBreadcrumbsWithObject(
            typeEnum: ObjectTypeEnum::SECONDARY,
            path: ['kvartiua'],
            seoObjectCode:  $object->seoUrl
        );

        $this->assertEquals('kvartiua', $response[1]->seo);

    }
}
