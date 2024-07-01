<?php

namespace App\Modules\Tool\Models\Attribute;

use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Tool\Models\Value\Value;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttributeValue extends Model
{
    protected $table = 'tool.attribute_value';

    protected $fillable = [
        'object_id',
        'value_id',
        'attribute_id',
    ];

    public function object(): BelongsTo
    {
        return $this->belongsTo(ObjectModel::class, 'object_id');
    }

    public function value(): BelongsTo
    {
        return $this->belongsTo(Value::class, 'value_id');
    }

    public function attribute(): BelongsTo
    {
        return $this->belongsTo(Attribute::class, 'attribute_id');
    }
}
