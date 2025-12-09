<?php

namespace Database\Factories;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    protected $model = Inventory::class;

    public function definition(): array
    {
        $quantity = $this->faker->numberBetween(0, 500);
        
        return [
            'product_id' => Product::factory(),
            'quantity' => $quantity,
            'reserved_quantity' => $this->faker->numberBetween(0, min(10, $quantity)),
            'reorder_level' => $this->faker->numberBetween(10, 50),
            'reorder_quantity' => $this->faker->numberBetween(50, 200),
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => $this->faker->numberBetween(0, 15),
            'reserved_quantity' => 0,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => 0,
            'reserved_quantity' => 0,
        ]);
    }
}
