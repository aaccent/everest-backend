<?php

namespace App\Modules\Tool\Contracts\Banner;

use App\Modules\Tool\Dto\Banner\ServiceBannerDto;

interface BannerRepositoryContract
{
    /**
     * @return ServiceBannerDto
     */
    public function findActiveBanner(): ServiceBannerDto;
}
