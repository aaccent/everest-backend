<?php

namespace App\Modules\Catalog\Models\Category;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'catalog.categories';

    protected $fillable = [
        'name',
        'type_id',
    ];
}
