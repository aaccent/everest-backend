<?php

namespace App\Modules\Tool\database\seeders;

use App\Modules\Tool\Models\ExclusiveOffer\ExclusiveOffer;
use App\Modules\Tool\Models\ExclusiveOfferItem\ExclusiveOfferItem;
use Illuminate\Database\Seeder;

class ExclusiveOffersSeeder extends Seeder
{
    public function run(): void
    {
        $exclusiveOffer = ExclusiveOffer::create([
            'title' => 'Эксклюзивные предложения',
        ]);

        $offerItems = [
            [
                'title' => 'Предложение 1',
                'text' => 'Описание предложения 1',
            ],
            [
                'title' => 'Предложение 2',
                'text' => 'Описание предложения 2',
            ],
            [
                'title' => 'Предложение 3',
                'text' => 'Описание предложения 3',
            ],
        ];

        foreach ($offerItems as $item) {
            ExclusiveOfferItem::create([
                'exclusive_offer_id' => $exclusiveOffer->id,
                'title' => $item['title'],
                'text' => $item['text'],
            ]);
        }
    }

}
