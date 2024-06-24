<?php

namespace App\Modules\Catalog\Models\Type;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $table = 'catalog.types';

    protected $fillable = [
        'name',
    ];
}
