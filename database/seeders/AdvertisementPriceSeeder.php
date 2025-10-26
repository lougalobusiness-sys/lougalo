<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AdvertisementPrice;

class AdvertisementPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prices = [
            [
                'duration_days' => 1,
                'price' => 5000,
                'description' => 'Publicité pour 1 jour - Idéal pour tester',
                'is_active' => true,
            ],
            [
                'duration_days' => 3,
                'price' => 12000,
                'description' => 'Publicité pour 3 jours - Courte durée',
                'is_active' => true,
            ],
            [
                'duration_days' => 7,
                'price' => 20000,
                'description' => 'Publicité pour 7 jours - Populaire',
                'is_active' => true,
            ],
            [
                'duration_days' => 15,
                'price' => 35000,
                'description' => 'Publicité pour 15 jours - Moyenne durée',
                'is_active' => true,
            ],
            [
                'duration_days' => 30,
                'price' => 60000,
                'description' => 'Publicité pour 30 jours - Longue durée',
                'is_active' => true,
            ],
        ];

        foreach ($prices as $price) {
            AdvertisementPrice::create($price);
        }
    }
}
