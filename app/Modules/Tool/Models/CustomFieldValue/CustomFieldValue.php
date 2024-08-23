<?php

namespace App\Modules\Tool\Models\CustomFieldValue;

use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Models\CustomField\CustomField;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomFieldValue extends Model
{
    protected $fillable = [
        'id',
        'custom_field_id',
        'value',
        'instance_id',
        'instance_type',
    ];

    protected $casts = [
        'value' => 'array',
        'instance_type' => CustomFieldInstanceEnum::class,
    ];

    public function customField(): HasOne
    {
        return $this->hasOne(CustomField::class, 'id', 'custom_field_id');
    }
}
