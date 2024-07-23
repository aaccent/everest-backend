<?php

namespace App\Modules\Tool\Models\Feedback;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'tool.feedback';

    protected $fillable = [
        'name',
        'phone',
        'text',
        'time'
    ];
}
