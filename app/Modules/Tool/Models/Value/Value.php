<?php

namespace App\Modules\Tool\Models\Value;

use Illuminate\Database\Eloquent\Model;

class Value extends Model
{
    protected $table = 'tool.values';

    protected $fillable = [
        'attribute_id',
        'value'
    ];
}
