<?php

namespace App\Modules\Catalog\Models\TypeOfLayout;

use Illuminate\Database\Eloquent\Model;

class TypeOfLayout extends Model
{
    protected $table = 'catalog.type_of_layouts';

    protected $fillable = [
        'new_building_id',
        'name',
        'layout_path'
    ];
}
