<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and gadgets'
            ],
            [
                'name' => 'Clothing',
                'description' => 'Fashion and apparel items'
            ],
            [
                'name' => 'Books',
                'description' => 'Books and educational materials'
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Home improvement and garden supplies'
            ],
            [
                'name' => 'Sports & Fitness',
                'description' => 'Sports equipment and fitness products'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
