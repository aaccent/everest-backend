<?php

namespace App\Modules\Tool\Models\ExclusiveOfferItem;

use App\Modules\Tool\Models\ExclusiveOffer\ExclusiveOffer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExclusiveOfferItem extends Model
{
    protected $table = 'tool.exclusive_offer_items';

    protected $fillable = [
        'exclusive_offer_id',
        'title',
        'text'
    ];


    /**
     * Связь с элементом exclusive_offer
     *
     * @return BelongsTo
     */
    public function exclusiveOffer(): BelongsTo
    {
        return $this->belongsTo(ExclusiveOffer::class, 'exclusive_offer_id');
    }
}
