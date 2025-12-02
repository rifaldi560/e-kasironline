<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Electronics
            [
                'name' => 'Wireless Bluetooth Headphones',
                'selling_price' => 299000,
                'purchase_price' => 200000,
                'stock' => 25,
                'category_id' => 1,
                'description' => 'High-quality wireless Bluetooth headphones with noise cancellation'
            ],
            [
                'name' => 'Smartphone Case',
                'selling_price' => 75000,
                'purchase_price' => 50000,
                'stock' => 50,
                'category_id' => 1,
                'description' => 'Protective smartphone case with screen protector'
            ],
            [
                'name' => 'USB-C Cable',
                'selling_price' => 25000,
                'purchase_price' => 15000,
                'stock' => 100,
                'category_id' => 1,
                'description' => 'Fast charging USB-C cable, 2 meters long'
            ],

            // Clothing
            [
                'name' => 'Cotton T-Shirt',
                'selling_price' => 85000,
                'purchase_price' => 55000,
                'stock' => 30,
                'category_id' => 2,
                'description' => 'Comfortable 100% cotton t-shirt, available in multiple sizes'
            ],
            [
                'name' => 'Denim Jeans',
                'selling_price' => 299000,
                'purchase_price' => 200000,
                'stock' => 15,
                'category_id' => 2,
                'description' => 'Classic denim jeans with slim fit design'
            ],

            // Books
            [
                'name' => 'Laravel Development Guide',
                'selling_price' => 150000,
                'purchase_price' => 100000,
                'stock' => 20,
                'category_id' => 3,
                'description' => 'Comprehensive guide to Laravel framework development'
            ],
            [
                'name' => 'PHP Programming Basics',
                'selling_price' => 120000,
                'purchase_price' => 80000,
                'stock' => 25,
                'category_id' => 3,
                'description' => 'Beginner-friendly PHP programming book'
            ],

            // Home & Garden
            [
                'name' => 'Garden Hose',
                'selling_price' => 125000,
                'purchase_price' => 85000,
                'stock' => 12,
                'category_id' => 4,
                'description' => 'Durable garden hose, 50 meters long'
            ],
            [
                'name' => 'Plant Pot Set',
                'selling_price' => 95000,
                'purchase_price' => 65000,
                'stock' => 18,
                'category_id' => 4,
                'description' => 'Set of 3 decorative plant pots'
            ],

            // Sports & Fitness
            [
                'name' => 'Yoga Mat',
                'selling_price' => 175000,
                'purchase_price' => 120000,
                'stock' => 22,
                'category_id' => 5,
                'description' => 'Non-slip yoga mat with carrying strap'
            ],
            [
                'name' => 'Dumbbell Set',
                'selling_price' => 450000,
                'purchase_price' => 320000,
                'stock' => 8,
                'category_id' => 5,
                'description' => 'Adjustable dumbbell set (2-10kg each)'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
