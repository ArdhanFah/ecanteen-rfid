<?php

namespace Database\Seeders;

use App\Models\Food;
use Illuminate\Database\Seeder;

class FoodTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Food::create([
            'name' => 'Mie Setan',
            'price' => '10000',
            'stock' => 100,
            'jenis' => 'makanan',
            'image' => 'image/canteen/food/2.png',
            'canteen_id' => 1,
        ]);
        Food::create([
            'name' => 'Mie Pangit',
            'price' => '8000',
            'stock' => 86,
            'jenis' => 'makanan',
            'image' => 'image/canteen/food/3.png',
            'canteen_id' => 1,
        ]);
        Food::create([
            'name' => 'Bakmie Goreng',
            'price' => '7000',
            'stock' => 15,
            'jenis' => 'makanan',
            'image' => 'image/canteen/food/4.png',
            'canteen_id' => 1,
        ]);
        Food::create([
            'name' => 'Nasi Goreng',
            'price' => '8000',
            'stock' => 43,
            'jenis' => 'makanan',
            'image' => 'image/canteen/food/5.png',
            'canteen_id' => 1,
        ]);
        Food::create([
            'name' => 'Es Cincau',
            'price' => '4000',
            'stock' => 76,
            'jenis' => 'minuman',
            'image' => 'image/canteen/food/6.png',
            'canteen_id' => 1,
        ]);
        Food::create([
            'name' => 'Pop Ice',
            'price' => '3000',
            'stock' => 34,
            'jenis' => 'minuman',
            'image' => 'image/canteen/food/7.png',
            'canteen_id' => 1,
        ]);
        Food::create([
            'name' => 'Es Nutrisari',
            'price' => '3000',
            'stock' => 32,
            'jenis' => 'minuman',
            'image' => 'image/canteen/food/8.png',
            'canteen_id' => 1,
        ]);
        Food::create([
            'name' => 'Es Teh',
            'price' => '2000',
            'stock' => 12,
            'jenis' => 'minuman',
            'image' => 'image/canteen/food/9.png',
            'canteen_id' => 1,
        ]);
    }
}
