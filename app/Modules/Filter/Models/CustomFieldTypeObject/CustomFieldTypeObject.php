<?php

namespace App\Modules\Filter\Models\CustomFieldTypeObject;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Filter\Models\CustomField\CustomField;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomFieldTypeObject extends Model
{
    protected $table = 'filter.custom_fields_type_objects';

    protected $fillable = [
        'id',
        'type_id',
        'custom_field_id',
    ];

    protected $casts = [
        'type_id' => ObjectTypeEnum::class
    ];

    public function customField(): HasOne
    {
        return $this->hasOne(CustomField::class, 'id', 'custom_field_id');
    }
}
