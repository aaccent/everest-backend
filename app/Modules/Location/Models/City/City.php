<?php

namespace App\Modules\Location\Models\City;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $table = 'location.cities';

    protected $fillable = [
        'name',
        'slug',
        'latitude',
        'longitude',
        'city_id'
    ];
}
