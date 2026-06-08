<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::create(['name' => 'Computer Accessories']);
        Category::create(['name' => 'Phones']);
        Category::create(['name' => 'Laptops']);
        Category::create(['name' => 'Gaming']);
    }
}
