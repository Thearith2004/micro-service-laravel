<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => $this->faker->words(3, true),
            'slug' => $this->faker->unique()->slug(),
            'description' => $this->faker->paragraph(3),
            'price' => $this->faker->randomFloat(2, 9.99, 999.99),
            'sku' => strtoupper($this->faker->unique()->bothify('SKU-####-????')),
            'is_active' => $this->faker->boolean(90),
            'featured' => $this->faker->boolean(20),
        ];
    }

    public function electronics(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => $this->faker->randomElement([
                'Wireless Bluetooth Headphones',
                'Smart Watch Pro',
                '4K Ultra HD Monitor',
                'Gaming Keyboard RGB',
                'Portable Power Bank',
                'USB-C Hub Adapter',
                'Wireless Mouse',
                'Laptop Stand Aluminum',
            ]),
            'price' => $this->faker->randomFloat(2, 29.99, 599.99),
        ]);
    }

    public function clothing(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => $this->faker->randomElement([
                'Cotton T-Shirt Classic',
                'Denim Jeans Slim Fit',
                'Hoodie Pullover',
                'Running Shorts',
                'Winter Jacket',
                'Casual Sneakers',
                'Baseball Cap',
                'Leather Belt',
            ]),
            'price' => $this->faker->randomFloat(2, 19.99, 149.99),
        ]);
    }

    public function books(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => $this->faker->randomElement([
                'The Art of Programming',
                'Mystery at Midnight',
                'Cooking Made Easy',
                'History of Ancient Rome',
                'Science Fiction Adventures',
                'Self-Help Guide to Success',
                'Children\'s Bedtime Stories',
                'Photography Masterclass',
            ]),
            'price' => $this->faker->randomFloat(2, 9.99, 49.99),
        ]);
    }
}
