<?php

namespace App\Modules\Catalog\Models\Object;

use App\Modules\Catalog\Models\Category\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ObjectCategory extends Model
{
    protected $table = 'catalog.object_category';

    protected $fillable = [
        'object_id',
        'category_id',
    ];

    /**
     * @return BelongsTo
     */
    public function object(): BelongsTo
    {
        return $this->belongsTo(ObjectModel::class, 'object_id');
    }

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
