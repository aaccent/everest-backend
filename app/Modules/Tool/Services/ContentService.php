<?php

namespace App\Modules\Tool\Services;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;

use App\Modules\Catalog\Contracts\ObjectRepositoryContract;

use App\Modules\Catalog\Dto\ObjectDto;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;

use App\Modules\Location\Contracts\CityRepositoryContract;
use App\Modules\Location\Contracts\CountryRepositoryContract;
use App\Modules\Location\Dto\CityDto;
use App\Modules\Location\Dto\GetCountryWithCitiesDto;
use App\Modules\Tool\Contracts\Content\ContentServiceContract;
use App\Modules\Tool\Dto\Banner\NewBuildingBannerDto;
use App\Modules\Tool\Dto\Banner\ServiceBannerDto;
use App\Modules\Tool\Dto\DocumentDto\DocumentDto;
use App\Modules\Tool\Dto\ExclusiveOffer\ExclusiveOfferDTO;
use App\Modules\Tool\Repositories\BannerRepository;

class ContentService implements ContentServiceContract
{
    public function __construct(
        public NewBuildingRepositoryContract $buildingRepository,
        public ObjectRepositoryContract      $objectRepository,
        public CityRepositoryContract        $cityRepository,
        public CountryRepositoryContract     $countryRepository,
        public BannerRepository $bannerRepository
    )
    {
    }

    /**
     * @return array<NewBuildingDto>
     */
    public function getNewBuildings(): array
    {
        return $this->buildingRepository->getToMainPage();
    }

    /**
     * @return array<NewBuildingBannerDto>
     */
    public function getNewBuildingsComplexBannerCatalog(): array
    {
        return $this->buildingRepository->getToBannerCatalogPage();
    }

    /**
     * @return array<ObjectDto>
     */
    public function getNewObjects(): array
    {
        return $this->objectRepository->getNewObjects();
    }

    /**
     * @param int $countryId
     * @return GetCountryWithCitiesDto
     */
    public function getCity(int $countryId, bool $isOffice): GetCountryWithCitiesDto
    {
        $country = $this->countryRepository->getById($countryId);

        $cites = $this->cityRepository->getByCountryId($countryId, $isOffice);

        return new GetCountryWithCitiesDto(
            country: $country,
            cities: $cites
        );
    }

    /**
     * @return ServiceBannerDto
     */
    public function retrieveServiceBanner(): ServiceBannerDto
    {
        return $this->bannerRepository->getActiveBanner();
    }

    public function getNearbyNewBuildings(float $latitude, float $longitude, int $radius): array
    {
        return $this->buildingRepository->getComplexBuildingsWithinDistance($latitude, $longitude, $radius);
    }

    /**
     * @return array
     */
    public function getAllBonuses(): array
    {
        return $this->bannerRepository->getAllActiveBonuses();
    }

    public function getAllExclusiveOffers(): ExclusiveOfferDTO
    {
        return $this->bannerRepository->getAllActiveOffers();
    }

    /**
     * Get documents by complex code.
     *
     * @param string $complexCode
     * @return array<DocumentDto>
     */
    public function getDocumentsByComplexCode(string $complexCode): array
    {
        return $this->buildingRepository->getDocumentsByComplexCode($complexCode);
    }
}
