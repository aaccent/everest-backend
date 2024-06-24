<?php

namespace App\Modules\Tool\Models\Entity;

use Illuminate\Database\Eloquent\Model;

class Entity extends Model
{
    protected $table = 'tool.entities';

    protected $fillable = [
        'type',
    ];
}
