<?php

namespace App\Modules\Catalog\Models\Category;

use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Models\Type\Type;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'catalog.categories';

    protected $fillable = [
        'name',
    ];

    public function objectCategories(): HasMany
    {
        return $this->hasMany(ObjectCategory::class, 'category_id');
    }
}
