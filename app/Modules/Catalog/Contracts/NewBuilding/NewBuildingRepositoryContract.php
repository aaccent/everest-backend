<?php

namespace App\Modules\Catalog\Contracts\NewBuilding;

use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailBuildingProgressDateDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingBuildingProgressDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use Carbon\Carbon;
use App\Modules\Tool\Dto\DocumentDto\DocumentDto;

interface NewBuildingRepositoryContract
{
    /**
     * @return array<NewBuildingDto>
     */
    public function getToMainPage(): array;
    public function getToBannerCatalogPage(): array;
    public function getById(int $newBuildingId): NewBuildingDto;
    public function getByCode(string $code): NewBuildingDto;

    public function getObjectsByNewBuildingId(int $newBuildingId): array;

    public function newBuildingsObjects(array $ids): array;

    public function getNewBuildingObjectIds(int $newBuildingId): array;

    public function getComplexCharacteristics(int $complexId): array;

    /**
     * Получение новостроек в указанном радиусе от заданных координат.
     *
     * @param float $latitude
     * @param float $longitude
     * @param int $radius
     * @return array<NewBuildingDto>
     */
    public function getComplexBuildingsWithinDistance(float $latitude, float $longitude, int $radius): array;

    /**
     * @param int $newBuildingId
     * @return array<DocumentDto>
     */
    public function getDocumentsByNewBuildingId(int $newBuildingId): array;

    /**
     * @param int $newBuildingId
     * @param Carbon $dateFrom
     * @param Carbon $dateTo
     * @return NewBuildingBuildingProgressDto[]
     */
    public function getNewBuildingComplexDetailBuildingProgress(int $newBuildingId, Carbon $dateFrom, Carbon $dateTo): array;

    public function getNewBuildingComplexDetailBuildingProgressDate(int $newBuildingId): GetNewBuildingComplexDetailBuildingProgressDateDto;
}
