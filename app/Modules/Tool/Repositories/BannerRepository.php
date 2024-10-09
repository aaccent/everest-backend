<?php

namespace App\Modules\Tool\Repositories;

use App\Modules\Tool\Contracts\Banner\BannerRepositoryContract;
use App\Modules\Tool\Dto\Banner\ServiceBannerDto;
use App\Modules\Tool\Dto\Bonus\BonusDTO;
use App\Modules\Tool\Models\Bonus\Bonus;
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
                photoUrl: $bonus->photo_url,
                title: $bonus->title,
                text: $bonus->text
            );
        })->toArray();
    }
}
