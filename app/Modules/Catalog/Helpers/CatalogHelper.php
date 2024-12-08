<?php

namespace App\Modules\Catalog\Helpers;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Contracts\TypeOfLayoutRepositoryContract;
use App\Modules\Catalog\Dto\CategoryDto;
use App\Modules\Catalog\Enums\ObjectStatusEnum;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Complex\Complex;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use App\Modules\Catalog\Repositories\ObjectRepository;
use App\Modules\Tool\Helpers\S3Helper;
use Illuminate\Support\Facades\Storage;

class CatalogHelper
{
    public static function getCountCategories(int $categoryId, mixed $dealType = null): int
    {
        $categoryRepository = app(CategoryRepositoryContract::class);
        $count = $categoryRepository->getCountObjectByCategory($categoryId, $dealType);
        return $count;
    }

    public static function getObjectCountByType(int $typeId): int
    {
        $categoryRepository = app(CategoryRepositoryContract::class);
        return $categoryRepository->getObjectCountByType($typeId);
    }
    public static function getCountObjectByCategory(int $categoryId): int
    {
        $category = Category::query()->find($categoryId);

        if ($category->seo_url === 'complexes') {
            return Complex::query()->where('category_id', $categoryId)
                ->whereHas('objects', function ($objectQuery){
                    $objectQuery->where('status', ObjectStatusEnum::SHOW);
                })
                ->count();
        }

        return ObjectCategory::query()
            ->where('category_id', $categoryId)
            ->count();
    }
    public static function getGalleryByObjectId(int $objectId): array
    {
        $categoryRepository = app(CategoryRepositoryContract::class);
        $typeOfLayoutRepository = app(TypeOfLayoutRepositoryContract::class);
        $objectRepository = app(ObjectRepositoryContract::class);

        $images = $categoryRepository->getGalleryByObjectId($objectId);
        $object = $objectRepository->getById($objectId);

        $layoutUrl = [];

        if (!is_null($object->typeOfLayoutId)) {
            $layoutPath = $typeOfLayoutRepository->getByIdImage($object->typeOfLayoutId);

            if (!is_null($layoutPath)) {
                $layoutUrl = [S3Helper::getUrl($layoutPath)];
            }
        }

        $images = [...$layoutUrl, ...$images];

        if(is_null($images)) {
            return ["images" => null, "count" => 0];
        }

        $count = count($images);

        return ["images" => $images, "count"=>$count];
    }

    /**
     * @param array<CategoryDto> $data
     * @return int
     */
    public static function getCountByArray(array $data): int
    {
        $count = 0;
        foreach ($data as $item) {
            $count = $count + $item->count;
        }
        return $count;
    }
}
