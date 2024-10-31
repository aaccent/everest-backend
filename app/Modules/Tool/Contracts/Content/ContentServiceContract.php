<?php

namespace App\Modules\Tool\Contracts\Content;

use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Location\Dto\CityDto;
use App\Modules\Location\Dto\GetCountryWithCitiesDto;
use App\Modules\Tool\Dto\Banner\NewBuildingBannerDto;
use App\Modules\Tool\Dto\Banner\ServiceBannerDto;
use App\Modules\Tool\Dto\ExclusiveOffer\ExclusiveOfferDTO;


interface ContentServiceContract
{
    /**
     * @return array<NewBuildingDto>
     */
    public function getNewBuildings(): array;

    /**
     * @return array<NewBuildingBannerDto>
     */
    public function getNewBuildingsComplexBannerCatalog(): array;

    /**
     * @return array<ObjectDto>
     */
    public function getNewObjects(): array;

    /**
     * @return CityDto[]
     */
    public function getCity(int $countryId, bool $isOffice): GetCountryWithCitiesDto;

    /**
     * @return ServiceBannerDto
     */
    public function retrieveServiceBanner(): ServiceBannerDto;


    /**
     * Получение новостроек рядом с указанными координатами.
     *
     * @param float $latitude
     * @param float $longitude
     * @param int $radius
     * @return array<NewBuildingDto>
     */
    public function getNearbyNewBuildings(float $latitude, float $longitude, int $radius): array;

    /**
     * @return array
     */
    public function getAllBonuses(): array;


    /**
     * @return ExclusiveOfferDTO
     */
    public function getAllExclusiveOffers(): ExclusiveOfferDTO;


    /**
     * @param string $complexCode
     * @return array<ObjectDto>
     */
    public function getDocumentsByComplexCode(string $complexCode): array;

}
