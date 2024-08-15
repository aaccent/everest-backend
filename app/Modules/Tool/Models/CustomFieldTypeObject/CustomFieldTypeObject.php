<?php

namespace App\Modules\Tool\Models\CustomFieldTypeObject;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use Illuminate\Database\Eloquent\Model;

class CustomFieldTypeObject extends Model
{
    protected $table = 'custom_fields_type_objects';

    protected $fillable = [
        'id',
        'type_id',
        'custom_field_id',
    ];

    protected $casts = [
        'type_id' => ObjectTypeEnum::class
    ];
}
