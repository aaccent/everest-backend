<?php

namespace App\Modules\Tool\Models\Attribute;

use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    protected $table = 'tool.attributes';

    protected $fillable = [
        'entity_id',
        'name',
        'input_type',
    ];
}
