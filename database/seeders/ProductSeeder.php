<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Dog Food - Chicken',
                'category' => 'Food',
                'description' => 'High-quality chicken dog food.',
                'price' => 20.99,
                'image' => 'https://via.placeholder.com/150'
            ],
            [
                'name' => 'Cat Food - Salmon',
                'category' => 'Food',
                'description' => 'Nutritious salmon cat food.',
                'price' => 15.50,
                'image' => 'https://via.placeholder.com/150'
            ],
            [
                'name' => 'Dog Grooming Brush',
                'category' => 'Grooming',
                'description' => 'Soft bristles for your dog\'s coat.',
                'price' => 8.99,
                'image' => 'https://via.placeholder.com/150'
            ],
            [
                'name' => 'Cat Toy - Ball',
                'category' => 'Toys',
                'description' => 'Fun ball toy for your cat.',
                'price' => 4.50,
                'image' => 'https://via.placeholder.com/150'
            ],
            [
                'name' => 'Dog Leash',
                'category' => 'Accessories',
                'description' => 'Durable leash for walking your dog.',
                'price' => 12.75,
                'image' => 'https://via.placeholder.com/150'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
