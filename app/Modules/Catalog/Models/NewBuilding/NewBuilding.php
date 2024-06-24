<?php

namespace App\Modules\Catalog\Models\NewBuilding;

use Illuminate\Database\Eloquent\Model;

class NewBuilding extends Model
{
    protected $table = 'catalog.new_buildings';

    protected $fillable = [
        'name',
        'description'
    ];
}
