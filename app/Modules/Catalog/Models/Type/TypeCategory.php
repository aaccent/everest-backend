<?php

namespace App\Modules\Catalog\Models\Type;

use Illuminate\Database\Eloquent\Model;

class TypeCategory extends Model
{
    protected $table = 'catalog.type_category';

    protected $fillable = [
        'type_id',
        'category_id',
        'is_main'
    ];
}
