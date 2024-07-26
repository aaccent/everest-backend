<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use Illuminate\Http\Resources\Json\JsonResource;

class NewBuildingComplexDetailResource extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray(\Illuminate\Http\Request $request): array
    {
        return [
            'breadcrumbs' => $this['breadcrumbs'],
            'newBuilding' => [
                'id' => $this['newBuilding']->id,
                'name' => $this['newBuilding']->name,
                'code' => $this['newBuilding']->code,
                'mainImg' => $this['newBuilding']->main_img,
                'description' => $this['newBuilding']->description,
                'developerLogo' => $this['newBuilding']->developer_logo,
                'presentationLink' => $this['newBuilding']->presentation_link,
                'onHomePage' => $this['newBuilding']->on_home_page
            ],
            'objects' => $this->resource['objects']->map(function ($object) {
                return [
                    'id' => $object->id,
                    'title' => $object->title,
                    'name' => $object->name,
                    'minArea' => $object->min_area,
                    'typeObject' => $object->type_object,
                    'description' => $object->description,
                    'price' => $object->price,
                    'priceDiscount' => $object->price_discount,
                    'userId' => $object->user_id,
                    'mainImagePath' => $object->main_img_path,
                    'onHomePage' => $object->on_home_page,
                    'dealType' => $object->deal_type,
                    'shortTermRent' => $object->short_term_rent,
                    'publicationTime' => $object->publication_time
                ];
            })
        ];
    }
}
