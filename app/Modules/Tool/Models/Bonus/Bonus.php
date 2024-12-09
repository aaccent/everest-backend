<?php

namespace App\Modules\Tool\Models\Bonus;

use Illuminate\Database\Eloquent\Model;

class Bonus extends Model
{
    protected $fillable = [
        'photo_path',
        'title',
        'text',
        'is_visible',
    ];

    protected $table = 'tool.bonuses';
}
