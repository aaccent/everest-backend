<?php

namespace App\Modules\Location\Models\Country;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $table = 'location.countries';

    protected $fillable = [
        'name',
        'slug'
    ];
}
