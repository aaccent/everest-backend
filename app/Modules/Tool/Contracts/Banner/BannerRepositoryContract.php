<?php

namespace App\Modules\Tool\Contracts\Banner;

use App\Modules\Tool\Dto\Banner\ServiceBannerDto;
use App\Modules\Tool\Dto\Bonus\BonusDTO;
use App\Modules\Tool\Dto\ExclusiveOffer\ExclusiveOfferDTO;

interface BannerRepositoryContract
{
    /**
     * @return ServiceBannerDto
     */
    public function getActiveBanner(): ServiceBannerDto;

    /**
     * @return array
     */
    public function getAllActiveBonuses(): array;


    /**
     * @return ExclusiveOfferDTO
     */
    public function getAllActiveOffers(): ExclusiveOfferDTO;
}
