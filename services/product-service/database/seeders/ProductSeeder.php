<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Inventory;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        if ($categories->isEmpty()) {
            $this->command->warn('No categories found. Running CategorySeeder first...');
            $this->call(CategorySeeder::class);
            $categories = Category::all();
        }

        foreach ($categories as $category) {
            // Create 5-10 products per category
            $productCount = rand(5, 10);
            
            for ($i = 0; $i < $productCount; $i++) {
                $product = Product::factory()
                    ->for($category)
                    ->create([
                        'name' => $this->getProductName($category->slug, $i),
                        'slug' => $this->getProductSlug($category->slug, $i),
                    ]);

                // Create 1-4 images per product
                ProductImage::factory()
                    ->for($product)
                    ->primary()
                    ->create();

                ProductImage::factory()
                    ->for($product)
                    ->count(rand(1, 3))
                    ->create();

                // Create inventory record
                Inventory::factory()
                    ->for($product)
                    ->create();

                // Create 0-10 reviews per product
                Review::factory()
                    ->for($product)
                    ->count(rand(0, 10))
                    ->create();
            }
        }

        $this->command->info('Products seeded successfully!');
    }

    private function getProductName(string $categorySlug, int $index): string
    {
        $products = [
            'electronics' => [
                'Wireless Bluetooth Headphones Pro',
                'Smart Watch Series X',
                '4K Ultra HD Gaming Monitor',
                'Mechanical Gaming Keyboard RGB',
                'Portable Power Bank 20000mAh',
                'USB-C Hub 7-in-1 Adapter',
                'Wireless Ergonomic Mouse',
                'Aluminum Laptop Stand Adjustable',
                'Webcam 1080p HD',
                'Bluetooth Speaker Waterproof',
            ],
            'clothing' => [
                'Premium Cotton T-Shirt',
                'Slim Fit Denim Jeans',
                'Pullover Hoodie Fleece',
                'Athletic Running Shorts',
                'Waterproof Winter Jacket',
                'Casual Canvas Sneakers',
                'Classic Baseball Cap',
                'Genuine Leather Belt',
                'Wool Blend Sweater',
                'Yoga Pants High Waist',
            ],
            'books' => [
                'The Art of Clean Code',
                'Mystery at Midnight Manor',
                'Cooking Made Easy: 100 Recipes',
                'Ancient Rome: A Complete History',
                'Science Fiction: The Anthology',
                'Success Mindset: A Guide',
                'Bedtime Stories Collection',
                'Photography Masterclass',
                'Business Strategy Essentials',
                'Fitness and Nutrition Guide',
            ],
            'home-garden' => [
                'Stainless Steel Cookware Set',
                'Memory Foam Pillow',
                'LED Desk Lamp Dimmable',
                'Garden Tool Set 10-Piece',
                'Vacuum Cleaner Cordless',
                'Coffee Maker Programmable',
                'Throw Blanket Soft Fleece',
                'Plant Pot Ceramic Set',
                'Wall Clock Modern Design',
                'Storage Bins Collapsible',
            ],
            'sports-outdoors' => [
                'Yoga Mat Non-Slip',
                'Camping Tent 4-Person',
                'Resistance Bands Set',
                'Hiking Backpack 40L',
                'Water Bottle Insulated',
                'Bicycle Helmet Adjustable',
                'Fishing Rod and Reel Combo',
                'Sleeping Bag Lightweight',
                'Dumbbells Adjustable Set',
                'Running Armband Phone Holder',
            ],
            'toys-games' => [
                'Building Blocks Set 500 Pieces',
                'Board Game Family Edition',
                'Remote Control Car Racing',
                'Puzzle 1000 Pieces Landscape',
                'Action Figure Collectible',
                'Plush Teddy Bear Large',
                'Educational STEM Kit',
                'Card Game Strategy',
                'Dollhouse Wooden 3-Story',
                'Outdoor Play Set',
            ],
            'beauty-health' => [
                'Facial Cleanser Gentle',
                'Vitamin C Serum Anti-Aging',
                'Electric Toothbrush Sonic',
                'Hair Dryer Professional',
                'Massage Gun Deep Tissue',
                'Moisturizer SPF 30',
                'Makeup Brush Set 12-Piece',
                'Essential Oils Aromatherapy',
                'Nail Care Kit Complete',
                'Fitness Tracker Watch',
            ],
            'automotive' => [
                'Car Phone Mount Magnetic',
                'Dash Cam 1080p HD',
                'Tire Pressure Gauge Digital',
                'Car Vacuum Cleaner Portable',
                'Jump Starter Power Bank',
                'Floor Mats All-Weather',
                'Car Charger Dual USB',
                'Windshield Sun Shade',
                'Seat Covers Universal Fit',
                'Emergency Kit Roadside',
            ],
        ];

        $categoryProducts = $products[$categorySlug] ?? ['Product ' . ($index + 1)];
        return $categoryProducts[$index % count($categoryProducts)];
    }

    private function getProductSlug(string $categorySlug, int $index): string
    {
        $name = $this->getProductName($categorySlug, $index);
        return strtolower(str_replace(' ', '-', $name)) . '-' . uniqid();
    }
}
