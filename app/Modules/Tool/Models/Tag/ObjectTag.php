<?php

namespace App\Modules\Tool\Models\Tag;

use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
