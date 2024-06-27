<?php

namespace App\Modules\Tool\Models\Attribute;

use Illuminate\Database\Eloquent\Model;

class AttributeValue extends Model
{
    protected $table = 'tool.attribute_value';

    protected $fillable = [
        'object_id',
        'value_id',
        'attribute_id',
    ];
}
