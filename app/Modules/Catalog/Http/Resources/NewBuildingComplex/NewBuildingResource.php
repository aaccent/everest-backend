<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Filter\Models\CustomField\CustomFieldAnswer;
use App\Modules\Tool\Helpers\S3Helper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class NewBuildingResource extends JsonResource
{

    #[OA\Schema(
        schema: 'NewBuildingResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'id объекта',
                type: 'integer',
            ),
            new OA\Property(
                property: 'name',
                description: 'Название',
                type: 'string',
            ),
            new OA\Property(
                property: 'minPrice',
                description: 'минимальная цена квартиры в ЖК',
                type: 'integer',
            ),
            new OA\Property(
                property: 'tags',
                description: 'Теги',
                type: 'array',
                items: new OA\Items(
                    properties: [
                        new OA\Property(
                            property: 'id',
                            description: 'ID тега',
                            type: 'integer',
                        ),
                        new OA\Property(
                            property: 'name',
                            description: 'Название тега',
                            type: 'string',
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Property(
                property: 'status',
                description: 'Статус',
                type: 'string',
                format: 'date-time',
            ),
            new OA\Property(
                property: 'seoUrl',
                description: 'Код новостройки',
                type: 'string',
            ),
            new OA\Property(
                property: 'objectsType',
                description: 'Типы объектов',
                type: 'array',
                items: new OA\Items(
                    ref: "#/components/schemas/NewBuildingResource"
                ),
            ),
            new OA\Property(
                property: 'latitude',
                description: 'Широта объекта',
                type: 'float',
            ),
            new OA\Property(
                property: 'longitude',
                description: 'Долгота объекта',
                type: 'float',
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var NewBuildingDto $this */

        $results = DB::table('catalog.objects')
            ->leftJoin('filter.custom_field_values', 'catalog.objects.id', '=', 'filter.custom_field_values.instance_id')
            ->join('filter.custom_fields', 'filter.custom_field_values.custom_field_id', '=', 'filter.custom_fields.id')
            ->select('custom_field_answer_id', DB::raw('MIN(price) as min_price'), DB::raw('MIN(min_area) as min_area'), DB::raw('MIN(catalog.objects.id) as min_id'))
            ->where('filter.custom_fields.instance_type', 'object')
            ->where('filter.custom_fields.slug', 'rooms')
            ->where('catalog.objects.complex_id', 10)
            ->groupBy('custom_field_answer_id')
            ->orderByDesc(DB::raw('MIN(price)'))
            ->get();

        $array = $results->map(function ($row) {
            return [
                'id' => $row->min_id,
                'name' => $this->getText($row->custom_field_answer_id),
                'minArea' => (float)$row->min_area,
                'minPrice' => (float)$row->min_price,
            ];
        })->toArray();


        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => 'ул. Тестовая, д. 1',
            'minPrice' => $this->minPrice,
            'tags' => $this->tags,
            'status' => $this->status,
            'seoUrl' => $this->code,
            'mainImg' => S3Helper::getUrl($this->main_img),
            'description' => $this->description,
            'developerLogo' => S3Helper::getUrl($this->developer_logo),
            'presentationLink' => S3Helper::getUrl($this->presentation_link),
            'objectsType' => $array,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];
    }

    private  function getText(int $customFieldAnswerId): string
    {
        $answer = CustomFieldAnswer::query()->where('id', $customFieldAnswerId)->first()->answer;

        if ($answer !== 'Студия') {
            $answer = "$answer - комнатные";
        }

        return $answer;
    }
}
