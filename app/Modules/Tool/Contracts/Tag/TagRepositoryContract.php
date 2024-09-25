<?php

namespace App\Modules\Tool\Contracts\Tag;

use App\Modules\Tool\Dto\TagDto;

interface TagRepositoryContract
{
    /**
     * @param int $instanceId
     * @param string $instanceType
     * @return TagDto[]
     */
    public function getByInstanceIdAndType(int $instanceId, string $instanceType): array;
}
