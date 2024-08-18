<?php

namespace App\Modules\Tool\Models\CustomFieldValue;

use App\Modules\Tool\Models\CustomField\CustomField;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomFieldValue extends Model
{
    protected $fillable = [
        'id',
        'custom_field_id',
        'value',
        'instance_id'
    ];

    protected $casts = [
        'value' => 'array'
    ];

    public function customField(): HasOne
    {
        return $this->hasOne(CustomField::class, 'id', 'custom_field_id');
    }
}
