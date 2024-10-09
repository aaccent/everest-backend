<?php

namespace App\Modules\Tool\Contracts\Banner;

use App\Modules\Tool\Dto\Banner\ServiceBannerDto;
use App\Modules\Tool\Dto\Bonus\BonusDTO;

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
}
