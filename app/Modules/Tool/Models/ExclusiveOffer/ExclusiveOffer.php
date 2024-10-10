<?php

namespace App\Modules\Tool\Models\ExclusiveOffer;

use App\Modules\Tool\Models\ExclusiveOfferItem\ExclusiveOfferItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExclusiveOffer extends Model
{
    protected $table = 'tool.exclusive_offers';

    protected $fillable = [
        'title'
    ];

    /**
     * Связь с элементами exclusive_offer_items
     *
     * @return HasMany
     */
    public function items(): HasMany
    {
        return $this->hasMany(ExclusiveOfferItem::class, 'exclusive_offer_id');
    }
}
