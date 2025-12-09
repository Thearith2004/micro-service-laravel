<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Latest electronic devices and gadgets'],
            ['name' => 'Clothing', 'slug' => 'clothing', 'description' => 'Fashion and apparel for all occasions'],
            ['name' => 'Books', 'slug' => 'books', 'description' => 'Wide selection of books across all genres'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden', 'description' => 'Everything for your home and garden'],
            ['name' => 'Sports & Outdoors', 'slug' => 'sports-outdoors', 'description' => 'Gear for sports and outdoor activities'],
            ['name' => 'Toys & Games', 'slug' => 'toys-games', 'description' => 'Fun toys and games for all ages'],
            ['name' => 'Beauty & Health', 'slug' => 'beauty-health', 'description' => 'Beauty products and health essentials'],
            ['name' => 'Automotive', 'slug' => 'automotive', 'description' => 'Auto parts and accessories'],
        ];

        static $index = 0;
        $category = $categories[$index % count($categories)];
        $index++;

        return [
            'name' => $category['name'],
            'slug' => $category['slug'],
            'description' => $category['description'],
            'is_active' => true,
        ];
    }
}
