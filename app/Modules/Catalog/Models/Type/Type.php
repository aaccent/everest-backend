<?php

namespace App\Modules\Catalog\Models\Type;

use App\Modules\Catalog\Dto\Type\TypeDto;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\System\Helpers\S3Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Kalnoy\Nestedset\NodeTrait;

/**
 *
 *
 * @property int $id
 * @property string $name
 * @property string $seo_title
 * @property string|null $seo_keywords
 * @property string|null $seo_description
 * @property string|null $icon_url
 * @property string $seo_url
 * @property int $_lft
 * @property int $_rgt
 * @property int|null $parent_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Kalnoy\Nestedset\Collection<int, Category> $categories
 * @property-read int|null $categories_count
 * @property-read \Kalnoy\Nestedset\Collection<int, Type> $children
 * @property-read int|null $children_count
 * @property-read Type|null $parent
 * @method static \Kalnoy\Nestedset\Collection<int, static> all($columns = ['*'])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type ancestorsAndSelf($id, array $columns = [])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type ancestorsOf($id, array $columns = [])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type applyNestedSetScope(?string $table = null)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type countErrors()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type d()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type defaultOrder(string $dir = 'asc')
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type descendantsAndSelf($id, array $columns = [])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type descendantsOf($id, array $columns = [], $andSelf = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type fixSubtree($root)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type fixTree($root = null)
 * @method static \Kalnoy\Nestedset\Collection<int, static> get($columns = ['*'])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type getNodeData($id, $required = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type getPlainNodeData($id, $required = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type getTotalErrors()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type hasChildren()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type hasParent()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type isBroken()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type leaves(array $columns = [])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type makeGap(int $cut, int $height)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type moveNode($key, $position)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type newModelQuery()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type newQuery()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type orWhereAncestorOf(bool $id, bool $andSelf = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type orWhereDescendantOf($id)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type orWhereNodeBetween($values)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type orWhereNotDescendantOf($id)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type query()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type rebuildSubtree($root, array $data, $delete = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type rebuildTree(array $data, $delete = false, $root = null)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type reversed()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type root(array $columns = [])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereAncestorOf($id, $andSelf = false, $boolean = 'and')
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereAncestorOrSelf($id)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereCreatedAt($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereDescendantOf($id, $boolean = 'and', $not = false, $andSelf = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereDescendantOrSelf(string $id, string $boolean = 'and', string $not = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereIconUrl($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereId($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereIsAfter($id, $boolean = 'and')
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereIsBefore($id, $boolean = 'and')
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereIsLeaf()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereIsRoot()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereLft($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereName($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereNodeBetween($values, $boolean = 'and', $not = false, $query = null)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereNotDescendantOf($id)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereParentId($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereRgt($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereSeoDescription($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereSeoKeywords($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereSeoTitle($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereSeoUrl($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type whereUpdatedAt($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type withDepth(string $as = 'depth')
 * @method static \Kalnoy\Nestedset\QueryBuilder|Type withoutRoot()
 * @mixin \Eloquent
 */
class Type extends Model
{
    use NodeTrait;

    protected $table = 'catalog.types';

    protected $fillable = [
        'name',
        'icon_url',
        'seo_title',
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
            iconPath: $this->icon_url,
            name: $this->name,
            title: $this->seo_title,
            description: $this->seo_description,
            seoKeywords: $this->seo_keywords,
            seoUrl: $this->seo_url,
            categories: (array)$this->categories,
        );
    }

    public function getImageUrlAttribute(): ?string
    {
        return S3Helper::getImage($this->icon_url);
    }
}
