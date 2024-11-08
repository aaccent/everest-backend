<?php

namespace App\Modules\Catalog\database\seeders;

use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\Object\ObjectModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewBuildingMinPriceSeeder extends Seeder
{
    public function run(): void
    {
        $newBuildings = NewBuilding::all();
        foreach ($newBuildings as $newBuilding){
            $minPrice = $newBuilding->objects->min('price');
            $newBuilding->min_price = $minPrice;
            $newBuilding->save();
        }
    }
}
