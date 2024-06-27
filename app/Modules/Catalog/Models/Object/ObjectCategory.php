<?php

namespace App\Modules\Catalog\Models\Object;

use Illuminate\Database\Eloquent\Model;

class ObjectCategory extends Model
{
    protected $table = 'catalog.object_category';

    protected $fillable = [
        'object_id',
        'category_id',
    ];
}
