<?php

namespace App\Modules\Tool\Models\Contact;

use App\Modules\Location\Models\City\City;
use App\Modules\Tool\database\factories\ContactFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    use HasFactory;

    protected $table = 'tool.contacts';

    protected $fillable = [
        'email',
        'phone',
        'photo',
        'work_week_day_from',
        'work_week_day_to',
        'work_time_from',
        'work_time_to',
        'longitude',
        'latitude,',
        'city_id'
    ];

    /**
     * @return BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    protected static function newFactory(): ContactFactory
    {
        return ContactFactory::new();
    }

}
