<?php

namespace App\Modules\Catalog\Models\NewBuilding;

use Illuminate\Database\Eloquent\Model;

class NewBuildingList extends Model
{
    protected $table = 'catalog.new_building_list';

    protected $fillable = [
        'new_building_id',
        'object_id'
    ];
}
