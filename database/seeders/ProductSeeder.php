<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'title'       => 'Wireless Keyboard',
            'description' => 'Patogus belaidis klaviatūra biurui.',
            'price'       => 29.99,
            'date_added'  => '2024-01-10',
            'category_id' => 1,
        ]);

        Product::create([
            'title'       => 'USB-C Hub',
            'description' => '7 prievadų USB-C šakotuvas.',
            'price'       => 19.99,
            'date_added'  => '2024-02-05',
            'category_id' => 1,
        ]);

        Product::create([
            'title'       => 'Samsung Galaxy A54',
            'description' => 'Vidutinės klasės išmanusis telefonas.',
            'price'       => 349.00,
            'date_added'  => '2024-03-01',
            'category_id' => 2,
        ]);

        Product::create([
            'title'       => 'Lenovo IdeaPad 3',
            'description' => 'Studentiškas nešiojamas kompiuteris.',
            'price'       => 499.00,
            'date_added'  => '2024-01-20',
            'category_id' => 3,
        ]);

        Product::create([
            'title'       => 'Gaming Mouse',
            'description' => 'Žaidimų pelė su RGB apšvietimu.',
            'price'       => 45.00,
            'date_added'  => '2024-04-15',
            'category_id' => 4,
        ]);
    }
}
