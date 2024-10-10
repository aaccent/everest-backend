<?php

namespace App\Modules\Tool\database\seeders;

use App\Modules\Tool\Models\Bonus\Bonus;
use Illuminate\Database\Seeder;

class BonusSeeder extends Seeder
{
    public function run(): void
    {
        Bonus::create([
            'photo_path' => '/images/hoff.png',
            'title' => 'Бонус 1',
            'text' => 'Текст бонуса 1',
        ]);

        Bonus::create([
            'photo_path' => '/images/leroy.png',
            'title' => 'Бонус 2',
            'text' => 'Текст бонуса 2',
        ]);

        Bonus::create([
            'photo_path' => '/images/mn_mebel.png',
            'title' => 'Бонус 3',
            'text' => 'Текст бонуса 3',
        ]);
    }
}
