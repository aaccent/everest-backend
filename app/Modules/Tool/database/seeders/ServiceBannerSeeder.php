<?php

namespace App\Modules\Tool\database\seeders;

use App\Modules\Tool\Models\ServiceBanner\ServiceBanner;
use Illuminate\Database\Seeder;

class ServiceBannerSeeder extends Seeder
{
    public function run() : void
    {
        $banner1 = ServiceBanner::create([
            'title' => 'Первый баннер услуги',
            'text' => 'Описание первого баннера',
            'image' => 'images/banner-service-image-one.png',
            'link' => '/service-banner-one',
            'is_active' => true,
        ]);

        $banner2 = ServiceBanner::create([
            'title' => 'Второй баннер услуги',
            'text' => 'Описание второго баннера',
            'image' => 'images/banner-service-image-two.png',
            'link' => '/service-banner-two',
            'is_active' => false,
        ]);


            $banner1->tags()->attach(1, ['instance_type' => 'App\Modules\Tool\Models\ServiceBanner\ServiceBanner']);
            $banner2->tags()->attach(5, ['instance_type' => 'App\Modules\Tool\Models\ServiceBanner\ServiceBanner']);

    }
}
