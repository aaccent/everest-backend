<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Modules\Catalog\database\seeders\CategorySeeder;
use App\Modules\Catalog\database\seeders\NewBuildingSeeder;
use App\Modules\Catalog\database\seeders\SecondarySeeder;
use App\Modules\Catalog\database\seeders\TypeSeeder;
use App\Modules\Location\database\seeders\LocationSeeder;
use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use App\Modules\Tool\database\seeders\BonusSeeder;
use App\Modules\Tool\database\seeders\DocumentationProjectSeeder;
use App\Modules\Tool\database\seeders\ExclusiveOffersSeeder;
use App\Modules\Tool\database\seeders\FilterSeeder;
use App\Modules\Tool\database\seeders\ServiceBannerSeeder;
use App\Modules\Tool\Models\ServiceBanner\ServiceBanner;
use App\Modules\Tool\database\seeders\ContactSeeder;
use App\Modules\Catalog\database\seeders\NewBuildingMinPriceSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LocationSeeder::class,
            TypeSeeder::class,
            NewBuildingSeeder::class,
        ]);
        if (app()->environment() == 'dev') {
            $this->call([
                SecondarySeeder::class
            ]);
        } else {
            $this->call([
                CategorySeeder::class
            ]);
        }
        $this->call([
            FilterSeeder::class,
            ServiceBannerSeeder::class,
            BonusSeeder::class,
            ExclusiveOffersSeeder::class,
            DocumentationProjectSeeder::class,
            ContactSeeder::class,
            NewBuildingMinPriceSeeder::class,
        ]);


    }
}
