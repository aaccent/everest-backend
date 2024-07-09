<?php

namespace App\Modules\Catalog\Models\Type;

use App\Modules\Catalog\Models\Category\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Kalnoy\Nestedset\NodeTrait;

class Type extends Model
{
    use NodeTrait;

    protected $table = 'catalog.types';

    protected $fillable = [
        'name',
        'seo_url',
        '_lft',
        '_rgt',
        'parent_id',
    ];

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'type_id');
    }
}
