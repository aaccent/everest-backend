<?php

namespace App\Modules\Filter\Models\CustomFieldValue;

use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Filter\Models\CustomField\CustomField;
use App\Modules\Filter\Models\CustomField\CustomFieldAnswer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomFieldValue extends Model
{
    protected $table = 'filter.custom_field_values';

    protected $fillable = [
        'id',
        'custom_field_answer_id',
        'custom_field_id',
        'value',
        'instance_id',
    ];

    protected $casts = [
//        'instance_type' => CustomFieldInstanceEnum::class,
    ];

    public function scopeComplex($query)
    {
        return $query->whereHas('customField', function ($query) {
            $query->where('instance_type', 'complex');
        });
    }

    public function customField(): HasOne
    {
        return $this->hasOne(CustomField::class, 'id', 'custom_field_id');
    }

    public function object(): HasOne
    {
        return $this->hasOne(ObjectModel::class, 'id', 'instance_id');
    }

    public function answer(): HasOne
    {
        return $this->hasOne(CustomFieldAnswer::class, 'id', 'custom_field_answer_id');
    }

}
