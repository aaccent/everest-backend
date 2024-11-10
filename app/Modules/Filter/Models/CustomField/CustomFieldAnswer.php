<?php

namespace App\Modules\Filter\Models\CustomField;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomFieldAnswer extends Model
{
    protected $table = 'filter.custom_field_answers';

    protected $fillable = [
        'custom_field_id',
        'answer',
    ];

    public function customField(): HasOne
    {
        return $this->hasOne(CustomField::class, 'id', 'custom_field_id');
    }

}
