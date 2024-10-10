<?php

namespace App\Modules\Tool\Models\Bonus;

use Illuminate\Database\Eloquent\Model;

class Bonus extends Model
{
    protected $fillable = [
        'photo_url',
        'title',
        'text',
    ];

    protected $table = 'tool.bonuses';
}
