<?php

namespace App\Modules\Location\Models\Area;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $table = 'location.areas';

    protected $fillable = [
        'name',
        'city_id',
    ];
}
