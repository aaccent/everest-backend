<?php

namespace App\Modules\Catalog\Models\Type;

use App\Modules\Catalog\Models\Category\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TypeCategory extends Model
{
    protected $table = 'catalog.type_category';

    protected $fillable = [
        'type_id',
        'category_id',
        'is_main'
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'type_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

}
