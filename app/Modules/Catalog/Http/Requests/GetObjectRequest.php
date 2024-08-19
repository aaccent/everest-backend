<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Tool\Dto\FilterCustomFieldDto;
use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

class GetObjectRequest extends FormRequest
{

    /**
     * @return array<string, array<string>>
     */
    #[OA\Schema(
        schema: 'GetObjectRequest',
        properties: [
            new OA\Property(
                property: 'chainUrl',
                description: 'Ссылка',
                type: 'string',
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'chainUrl' => ['string'],
        ];
    }
}


