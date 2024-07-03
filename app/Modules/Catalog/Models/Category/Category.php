<?php

namespace App\Modules\Catalog\Models\Category;

use App\Modules\Catalog\Models\Object\ObjectCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
    ];
}
