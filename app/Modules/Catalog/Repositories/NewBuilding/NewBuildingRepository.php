<?php

namespace App\Modules\Catalog\Repositories\NewBuilding;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Tool\Models\CategoryFields\CategoryField;
use App\Modules\Tool\Models\CustomField\CustomField;
use App\Modules\Tool\Models\CustomFieldValue\CustomFieldValue;
use Exception;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class NewBuildingRepository implements NewBuildingRepositoryContract
{
    /**
     * @return array<NewBuildingDto>
     */
    public function getToMainPage(): array
    {
        return NewBuilding::query()
            ->where('on_home_page', true)
            ->limit(5)
            ->with(['objects'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function (NewBuilding $newBuilding) {
                return $newBuilding->toDto();
            })
            ->toArray();
    }

    public function getById(int $newBuildingId): NewBuildingDto
    {
        $newBuilding = NewBuilding::query()
            ->where('id', '=', $newBuildingId)
            ->first();

        if (is_null($newBuilding)) {
            throw new NotFoundHttpException();
        }

        return $newBuilding->toDto();
    }

    public function getByCode(string $code): NewBuildingDto
    {
        $newBuilding = NewBuilding::query()
            ->where('code', '=', $code)
            ->first();

        if (is_null($newBuilding)) {
            throw new NotFoundHttpException();
        }

        return $newBuilding->toDto();
    }

    /**
     * Get objects by new building ID
     *
     * @param int $newBuildingId
     * @return array
     */
    public function getObjectsByNewBuildingId(int $newBuildingId): array
    {
        return NewBuildingList::query()
            ->join('catalog.objects', 'catalog.new_building_list.object_id', '=', 'catalog.objects.id')
            ->where('catalog.new_building_list.new_building_id', $newBuildingId)
            ->select('catalog.objects.*')
            ->get()
            ->toArray();
    }

    public function newBuildingsObjects(array $ids): array
    {
        return NewBuilding::query()
            ->whereIn('category_id', $ids)
            ->get()
            ->pluck('id')
            ->toArray();
    }

    public function getNewBuildingObjectIds(int $newBuildingId): array
    {
        return NewBuildingList::query()
            ->where('new_building_id', $newBuildingId)
            ->pluck('object_id')
            ->toArray();
    }

    public function getComplexCharacteristics(int $complexId): array
    {
        return [
            [
                [
                    'name' => 'Застройщик',
                    'value' => 'Донстрой',
                ],
                [
                    'name' => 'Класс объекта',
                    'value' => 'Бизнес',
                ],
                [
                    'name' => 'Срок сдачи',
                    'value' => 'II кв. 2025 год',
                ],
                [
                    'name' => 'Корпусов',
                    'value' => 2,
                ],
                [
                    'name' => 'Этажность',
                    'value' => 24,
                ],
                [
                    'name' => 'Кол-во квартир',
                    'value' => 223,
                ],
                [
                    'name' => 'Площадь квартир',
                    'value' => '23.41 - 75.67 м²',
                ],
                [
                    'name' => 'Материал стен',
                    'value' => 'Кирпич',
                ],
                [
                    'name' => 'Кол-во машино-мест',
                    'value' => 321,
                ],
            ],
        ];
    }
}
