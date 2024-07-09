<?php

namespace App\Modules\Catalog\Models\Type;

use App\Modules\Catalog\Dto\TypeDto;
use App\Modules\Catalog\Dto\TypeWithCategoriesDto;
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

    public function toDto(): TypeDto
    {
        return new TypeDto(
            id: $this->id,
            name: $this->name,
            seoTitle: $this->seo_title,
            seoDescription: $this->seo_description,
            seoKeywords: $this->seo_keywords,
            icon_path: $this->icon_url
        );
    }
}
