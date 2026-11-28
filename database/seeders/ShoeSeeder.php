<?php

namespace Database\Seeders;

use App\Models\Shoe;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ShoeSeeder extends Seeder
{
    public function run(): void
    {
        $sneakers = Category::create(['name' => 'Sneakers']);
        $casual = Category::create(['name' => 'Casual']);
        $running = Category::create(['name' => 'Running']);

        $shoes = [
            [
                'name' => 'Air Force 1',
                'brand' => 'Nike',
                'category_id' => $sneakers->id,
                'price' => 5495,
            ],
            [
                'name' => 'Chuck Taylor All Star',
                'brand' => 'Converse',
                'category_id' => $casual->id,
                'price' => 3990,
            ],
            [
                'name' => 'Suede Classic',
                'brand' => 'Puma',
                'category_id' => $sneakers->id,
                'price' => 4200,
            ],
            [
                'name' => 'Old Skool',
                'brand' => 'Vans',
                'category_id' => $casual->id,
                'price' => 3995,
            ],
            [
                'name' => 'Gel-Kayano 30',
                'brand' => 'ASICS',
                'category_id' => $running->id,
                'price' => 8990,
            ],
            [
                'name' => 'Dunk Low',
                'brand' => 'Nike',
                'category_id' => $sneakers->id,
                'price' => 4995,
            ],
            [
                'name' => 'Club C 85',
                'brand' => 'Reebok',
                'category_id' => $casual->id,
                'price' => 4295,
            ],
            [
                'name' => 'Ultraboost Light',
                'brand' => 'Adidas',
                'category_id' => $running->id,
                'price' => 9500,
            ],
            [
                'name' => 'Forum Low',
                'brand' => 'Adidas',
                'category_id' => $sneakers->id,
                'price' => 5200,
            ],
            [
                'name' => 'Authentic',
                'brand' => 'Vans',
                'category_id' => $casual->id,
                'price' => 3500,
            ],
            [
                'name' => 'Pegasus 40',
                'brand' => 'Nike',
                'category_id' => $running->id,
                'price' => 6500,
            ],
            [
                'name' => '574 Core',
                'brand' => 'New Balance',
                'category_id' => $casual->id,
                'price' => 4800,
            ],
            [
                'name' => 'RS-X',
                'brand' => 'Puma',
                'category_id' => $sneakers->id,
                'price' => 5900,
            ],
            [
                'name' => 'Fresh Foam 1080',
                'brand' => 'New Balance',
                'category_id' => $running->id,
                'price' => 8995,
            ],
            [
                'name' => 'Classic Leather',
                'brand' => 'Reebok',
                'category_id' => $casual->id,
                'price' => 3995,
            ],
            [
                'name' => 'Air Max 90',
                'brand' => 'Nike',
                'category_id' => $sneakers->id,
                'price' => 6995,
            ],
            [
                'name' => 'Gel-Contend 8',
                'brand' => 'ASICS',
                'category_id' => $running->id,
                'price' => 3990,
            ],
            [
                'name' => 'Gazelle',
                'brand' => 'Adidas',
                'category_id' => $casual->id,
                'price' => 5500,
            ],
            [
                'name' => 'Clyde',
                'brand' => 'Puma',
                'category_id' => $sneakers->id,
                'price' => 4500,
            ],
            [
                'name' => 'Revolution 7',
                'brand' => 'Nike',
                'category_id' => $running->id,
                'price' => 3200,
            ],
        ];

        foreach ($shoes as $shoe) {
            Shoe::create($shoe);
        }
    }
}
