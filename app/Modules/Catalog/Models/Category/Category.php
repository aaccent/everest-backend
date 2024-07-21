<?php

namespace App\Modules\Catalog\Models\Category;

use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Dto\Category2Dto;
use App\Modules\Catalog\Dto\CategoryDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Helpers\CatalogHelper;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\Type\Type;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Kalnoy\Nestedset\NodeTrait;

class Category extends Model
{
    use HasFactory;
    use NodeTrait;

    protected $table = 'catalog.categories';

    protected $casts = [
        'type_id' => ObjectTypeEnum::class,
    ];

    protected $fillable = [
        'name',
        'icon_psth',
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

    public function toDto(): CategoryDto
    {
        return new CategoryDto(
            id: $this->id,
            iconPath: $this->icon_url,
            name: $this->name,
            code: $this->seo_url,
            seoTitle: $this->seo_title,
            seoDescription: $this->seo_description,
            typeId: $this->type_id,
            count: CatalogHelper::getCountCategories($this->id),
        );
    }
}
