<?php

namespace Database\Seeders;

use App\Models\CoffeeShop;
use Illuminate\Database\Seeder;

class CoffeeShopSeeder extends Seeder
{
    public function run(): void
    {
        CoffeeShop::updateOrCreate(
            ['name' => 'Coffee House — Центр'],
            [
                'address' => 'ул. Советская, 45',
                'phone' => '+375294440001',
                'opening_time' => '08:00',
                'closing_time' => '22:00',
                'is_active' => true,
            ]
        );

        CoffeeShop::updateOrCreate(
            ['name' => 'Coffee House — Набережная'],
            [
                'address' => 'Набережная Франциска Скорины, 12',
                'phone' => '+375294440002',
                'opening_time' => '09:00',
                'closing_time' => '23:00',
                'is_active' => true,
            ]
        );
    }
}
