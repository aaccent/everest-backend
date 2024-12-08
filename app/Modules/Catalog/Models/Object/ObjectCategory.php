<?php

namespace App\Modules\Catalog\Models\Object;

use App\Modules\Catalog\Enums\ObjectStatusEnum;
use App\Modules\Catalog\Models\Category\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
/**
 *
 *
 * @property int $id
 * @property int $object_id
 * @property int $category_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Category $category
 * @property-read \App\Modules\Catalog\Models\Object\ObjectModel $object
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectCategory whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectCategory whereObjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectCategory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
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

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('show', function (Builder $builder) {
            $builder->whereHas('object', function ($objectQuery) {
                $objectQuery->where('status', ObjectStatusEnum::SHOW);
            });
        });
    }
}
