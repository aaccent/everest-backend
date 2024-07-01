<?php

namespace App\Modules\Tool\Models\Tag;

use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $table = 'tool.tags';

    protected $fillable = [
        'name'
    ];

    public function objects()
    {
        return $this->belongsToMany(ObjectModel::class, 'tool.object_tag', 'tag_id', 'object_id')
            ->withPivot('type')
            ->withTimestamps();
    }
}
