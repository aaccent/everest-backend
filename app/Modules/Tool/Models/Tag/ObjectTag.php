<?php

namespace App\Modules\Tool\Models\Tag;

use Illuminate\Database\Eloquent\Model;

class ObjectTag extends Model
{
    protected $table = 'tool.object_tag';

    protected $fillable = [
        'object_id',
        'tag_id',
        'type'
    ];


}
