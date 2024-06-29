<?php

namespace App\Modules\Tool\Models\Tag;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $table = 'tool.tags';

    protected $fillable = [
        'name'
    ];
}
