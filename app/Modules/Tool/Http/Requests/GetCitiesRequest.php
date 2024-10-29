<?php

namespace App\Modules\Tool\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

class GetCitiesRequest  extends FormRequest
{
    #[OA\Schema(
        schema: 'GetCitiesRequest',
        properties: [
            new OA\Property(
                property: 'isOffice',
                description: 'Города с офисами или нет',
                type: 'boolean',
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'isOffice' => ['sometimes', 'bool'],
        ];
    }
}
