<?php

namespace App\Modules\Tool\Dto\Banner;

class ServiceBannerDto
{
    /**
     * @param string $title
     * @param string|null $text
     * @param string|null $image
     * @param string $link
     * @param string $tags
     */
    public function __construct(
        public string $title,
        public ?string $text,
        public ?string $image,
        public string $link,
        public string $tags
    ) {}
}
