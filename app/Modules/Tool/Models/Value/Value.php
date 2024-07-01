<?php

namespace App\Modules\Tool\Models\Value;

use App\Modules\Tool\Models\Attribute\Attribute;
use App\Modules\Tool\Models\Attribute\AttributeValue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Value extends Model
{
    protected $table = 'tool.values';

    protected $fillable = [
        'attribute_id',
        'value'
    ];

    public function attribute(): BelongsTo
    {
        return $this->belongsTo(Attribute::class);
    }

    public function attributeValues(): HasMany
    {
        return $this->hasMany(AttributeValue::class);
    }
}
