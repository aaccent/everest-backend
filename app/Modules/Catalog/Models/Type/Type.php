<?php

namespace App\Modules\Catalog\Models\Type;

use App\Modules\Catalog\Models\Category\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Type extends Model
{
    protected $table = 'catalog.types';

    protected $fillable = [
        'name',
    ];

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'type_id');
    }
}
