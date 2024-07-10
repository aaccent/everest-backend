<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\Category2Dto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\GetSubCategoriesDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Models\Category\Category;

interface CatalogServiceContract
{

    //указать возвращаемый тип
    public function getAllCategories(): array;

    /**
     * @param GetSubCategoriesDto $getSubCategoriesDto
     * @return array<Category2Dto>
     */
    public function getSubCategories(GetSubCategoriesDto $getSubCategoriesDto): array;

    /**
     * @param GetSecondaryHousingDto $getSecondaryHousingDto
     * @return array<ObjectDto>
     */
    public function getSecondaryHousing(GetSecondaryHousingDto $getSecondaryHousingDto): array;

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPath(array $pathParts): array;
}
