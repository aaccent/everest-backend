<?php

namespace App\Modules\Location\Models\objectLocation;

use Illuminate\Database\Eloquent\Model;

class ObjectLocation extends Model
{
    protected $table = 'location.object_locations';

    protected $fillable = [
        'name',
        'city_id',
        'area_id',
        'home_number',
        'hull',
        'entrance',
        'apartment',
        'latitude',
        'longitude',
    ];
}
