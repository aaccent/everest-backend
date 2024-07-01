<?php

namespace App\Modules\Tool\Models\Entity;

use App\Modules\Tool\Models\Attribute\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Entity extends Model
{
    protected $table = 'tool.entities';

    protected $fillable = [
        'type',
    ];

    public function attributes(): HasMany
    {
        return $this->hasMany(Attribute::class);
    }
}
