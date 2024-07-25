<?php

namespace App\Modules\Tool\Models\Tag;

use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 *
 *
 * @property int $id
 * @property int $object_id
 * @property int $tag_id
 * @property string $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read ObjectModel $object
 * @property-read \App\Modules\Tool\Models\Tag\Tag $tag
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectTag newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectTag newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectTag query()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectTag whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectTag whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectTag whereObjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectTag whereTagId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectTag whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectTag whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ObjectTag extends Model
{
    protected $table = 'tool.object_tag';

    protected $fillable = [
        'object_id',
        'tag_id',
        'type'
    ];

    public function object(): BelongsTo
    {
        return $this->belongsTo(ObjectModel::class, 'object_id');
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class, 'tag_id');
    }
}
