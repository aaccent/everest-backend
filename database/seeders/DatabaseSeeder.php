<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Modules\Catalog\database\seeders\NewBuildingSeeder;
use App\Modules\Catalog\database\seeders\SecondarySeeder;
use App\Modules\Catalog\database\seeders\TypeSeeder;
use App\Modules\Tool\database\seeders\FilterSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TypeSeeder::class,
            NewBuildingSeeder::class,
            SecondarySeeder::class,
            FilterSeeder::class,
        ]);


        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
