<?php

namespace App\Modules\Tool\Models;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use Illuminate\Database\Eloquent\Model;

class CustomFieldValueTemp extends Model
{
    protected $table = 'tool.custom_field_value_temp';

    protected $fillable = [
        'custom_field_id',
        'object_type',
        'category_id',
        'value',
        'instance_type'
    ];

    protected $casts = [
        'value' => 'array',
        'object_type' => ObjectTypeEnum::class,
        'instance_type' => CustomFieldInstanceEnum::class,
    ];

}
