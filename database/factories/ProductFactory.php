<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
            'name' => fake()->word(),
            'price' => fake()->numberBetween(1000,10000),
            'category_id' => fake()->numberBetween(60,70),
            'country_id' => fake()->numberBetween(35,40),
            'description' => fake()->paragraph(),
            'image' => asset('/storage/products/1.jpg'),
            'count' => fake()->numberBetween(1,10),
        ];
    }
}
