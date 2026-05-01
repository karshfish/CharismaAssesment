<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sku' => fake()->unique()->numerify('SKU-######'),
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 5, 2000),
            'stock_quantity' => fake()->numberBetween(0, 100),
            'low_stock_threshold' => 10,
            'status' => fake()->randomElement(['active', 'inactive', 'discontinued']),
        ];
    }
}
