<?php

namespace App\Modules\Tool\Repositories;

use App\Modules\Tool\Contracts\Banner\BannerRepositoryContract;
use App\Modules\Tool\Dto\Banner\ServiceBannerDto;
use App\Modules\Tool\Dto\Bonus\BonusDTO;
use App\Modules\Tool\Dto\ExclusiveOffer\ExclusiveOfferDTO;
use App\Modules\Tool\Dto\ExclusiveOffer\ExclusiveOfferItemDTO;
use App\Modules\Tool\Models\Bonus\Bonus;
use App\Modules\Tool\Models\ExclusiveOffer\ExclusiveOffer;
use App\Modules\Tool\Models\ServiceBanner\ServiceBanner;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class BannerRepository implements BannerRepositoryContract
{
    /**
     * @return ServiceBannerDto
     */
    public function getActiveBanner(): ServiceBannerDto
    {
        $banner = ServiceBanner::with('tags')
            ->where('is_active', true)
            ->first();

        if (is_null($banner)) {
            throw new ModelNotFoundException();
        }

        $tags = $banner->tags->pluck('name')->implode(', ');

        return new ServiceBannerDto(
            title: $banner->title,
            text: $banner->text,
            image: $banner->image,
            link: $banner->link,
            tags: $tags
        );
    }

    /**
     * @return array
     */
    public function getAllActiveBonuses(): array
    {
        $bonuses = Bonus::where('is_visible', true)->get();

        return $bonuses->map(function ($bonus) {
            return new BonusDTO(
                id: $bonus->id,
                photoPath: $bonus->photo_path,
                title: $bonus->title,
                text: $bonus->text
            );
        })->toArray();
    }

    /**
     * @return ExclusiveOfferDTO
     */
    public function getAllActiveOffers(): ExclusiveOfferDTO
    {
        $offer = ExclusiveOffer::with('items')->first();

        if (is_null($offer)) {
            throw new ModelNotFoundException();
        }

        $items = $offer->items->map(function ($item) {
            return new ExclusiveOfferItemDTO(
                id: $item->id,
                title: $item->title,
                text: $item->text
            );
        })->toArray();

        return new ExclusiveOfferDTO(
            title: $offer->title,
            items: $items
        );
    }
}
