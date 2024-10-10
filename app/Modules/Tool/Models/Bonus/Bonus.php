<?php

namespace App\Modules\Tool\Models\Bonus;

use Illuminate\Database\Eloquent\Model;

class Bonus extends Model
{
    protected $fillable = [
        'photo_path',
        'title',
        'text',
    ];

    protected $table = 'tool.bonuses';
}
