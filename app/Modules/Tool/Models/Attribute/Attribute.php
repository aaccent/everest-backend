<?php

namespace App\Modules\Tool\Models\Attribute;

use App\Modules\Tool\Models\Entity\Entity;
use App\Modules\Tool\Models\Value\Value;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attribute extends Model
{
    protected $table = 'tool.attributes';

    protected $fillable = [
        'entity_id',
        'name',
        'input_type',
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function values(): HasMany
    {
        return $this->hasMany(Value::class);
    }

    public function attributeValues(): HasMany
    {
        return $this->hasMany(AttributeValue::class);
    }
}
