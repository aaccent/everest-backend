<?php

namespace App\Modules\Catalog\Models\Category;

use App\Modules\Catalog\Models\Type\Type;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Kalnoy\Nestedset\NodeTrait;

class Category extends Model
{
    use HasFactory;
    use NodeTrait;

    protected $table = 'catalog.categories';

    protected $fillable = [
        'name',
        'seo_title',
        'seo_keywords',
        'seo_description',
        'seo_url',
        '_lft',
        '_rgt',
        'parent_id',
        'type_id',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'type_id');
    }

//    public function children()
//    {
//        return $this->hasMany(Category::class, 'parent_id');
//    }

    public function parentType(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'parent_id');
    }

    public function subCategories()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function subCategoriesRecursive()
    {
        return $this->subCategories()->with('subCategoriesRecursive');
    }

}
