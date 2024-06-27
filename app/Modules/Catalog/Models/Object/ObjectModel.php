<?php

namespace App\Modules\Catalog\Models\Object;

use Illuminate\Database\Eloquent\Model;

class ObjectModel extends Model
{
    protected $table = 'catalog.objects';

    protected $fillable = [
        'title',
        'type_object',
        'description',
        'price',
        'price_discount',
        'user_id',
        'main_img_path',
    ];
}
