<?php

namespace Database\Seeders;

use App\Models\Canteen;
use Illuminate\Database\Seeder;

class CanteenTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Canteen::create([
            'name'=>'Warung Mbk Nita',
            'user_id'=>'2',
            'makanan'=>1,
            'minuman'=>1,
            'image'=>'image/all-canteens/1.png',
        ]);
        Canteen::create([
            'name'=>'Kantin Pak Sentot',
            'user_id'=>'3',
            'makanan'=>1,
            'minuman'=>1,
            'image'=>'image/all-canteens/2.png',
        ]);
        Canteen::create([
            'name'=>'Warung Bu Buyung',
            'user_id'=>'4',
            'makanan'=>1,
            'minuman'=>1,
            'image'=>'image/all-canteens/3.png',
        ]);
        Canteen::create([
            'name'=>'Warung Jajanan Bu Rini',
            'user_id'=>'5',
            'makanan'=>1,
            'minuman'=>1,
            'image'=>'image/all-canteens/4.png',
        ]);
        Canteen::create([
            'name'=>'Warung Ibu Tukiyah',
            'user_id'=>'6',
            'makanan'=>1,
            'minuman'=>1,
            'image'=>'image/all-canteens/5.png',
        ]);
        Canteen::create([
            'name'=>'Soto Ayam Bu Sus',
            'user_id'=>'7',
            'makanan'=>1,
            'minuman'=>1,
            'image'=>'image/all-canteens/6.png',
        ]);
        Canteen::create([
            'name'=>'Kantin Bu Lilik',
            'user_id'=>'8',
            'makanan'=>1,
            'minuman'=>1,
            'image'=>'image/all-canteens/7.png',
        ]);
        Canteen::create([
            'name'=>'Warteg Wareg',
            'user_id'=>'9',
            'makanan'=>1,
            'minuman'=>1,
            'image'=>'image/canteen/QT2BnJQnKlRO66fbrvlIvYwr2JuW9rk5cBbkL4Jz.png',
        ]);
        Canteen::create([
            'name'=>'Kantin Bapak Arif',
            'user_id'=>'10',
            'makanan'=>1,
            'minuman'=>1,
            'image'=>'image/canteen/QT2BnJQnKlRO66fbrvlIvYwr2JuW9rk5cBbkL4Jz.png',
        ]);
    }
}
