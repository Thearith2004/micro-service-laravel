<?php

namespace Database\Factories;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        $rating = $this->faker->numberBetween(1, 5);
        
        $reviews = [
            5 => [
                'Excellent product! Highly recommend.',
                'Best purchase I\'ve made this year!',
                'Outstanding quality and fast shipping.',
                'Exceeded my expectations in every way.',
                'Perfect! Exactly what I was looking for.',
            ],
            4 => [
                'Very good product, minor issues.',
                'Great value for money.',
                'Good quality, would buy again.',
                'Satisfied with the purchase.',
                'Nice product, works as described.',
            ],
            3 => [
                'It\'s okay, nothing special.',
                'Average product, does the job.',
                'Decent but could be better.',
                'Meets basic expectations.',
                'Not bad, not great either.',
            ],
            2 => [
                'Disappointed with the quality.',
                'Not as described in the listing.',
                'Had some issues with this product.',
                'Expected better for the price.',
                'Wouldn\'t recommend to others.',
            ],
            1 => [
                'Very poor quality, returning it.',
                'Complete waste of money.',
                'Broke after first use.',
                'Terrible product, avoid!',
                'Nothing like the description.',
            ],
        ];

        return [
            'product_id' => Product::factory(),
            'user_id' => $this->faker->uuid(),
            'rating' => $rating,
            'title' => $this->faker->sentence(4),
            'comment' => $this->faker->randomElement($reviews[$rating]),
            'is_verified_purchase' => $this->faker->boolean(80),
            'is_approved' => $this->faker->boolean(95),
        ];
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_verified_purchase' => true,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_approved' => true,
        ]);
    }
}
