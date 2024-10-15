<?php

namespace App\Modules\Catalog\Models\NewBuilding;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class NewBuildingBuildingProgress extends Model
{
    protected $table = 'catalog.new_building_building_progress';

    protected $fillable = [
        'new_building_id',
        'image_path',
        'date'
    ];

    protected $casts = [
        'date' => 'datetime'
    ];
}
