<?php

namespace App\Modules\Catalog\Helpers\NewBuilding;

use App\Modules\Catalog\Models\NewBuilding\NewBuilding;

class NewBuildingHelper
{
    /**
     * Получить теги для новостройки.
     *
     * @param NewBuilding $newBuilding
     * @return array
     */
    public static function getTags(NewBuilding $newBuilding): array
    {
        return $newBuilding->tags->map(fn($objectTag) => [
            'id' => $objectTag->tag->id,
            'name' => $objectTag->tag->name,
            'type' => $objectTag->type, // Добавляем тип тега
        ])->toArray();
    }
}
