<?php

namespace App\Modules\Filter\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

class MainFilterRequest extends FormRequest
{
    #[OA\Schema(
        schema: 'MainFilterRequest',
        properties: [
            new OA\Property(
                property: 'complexId',
                description: 'id complex',
                type: 'integer',
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'complexId' => ['sometimes', 'integer']
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
