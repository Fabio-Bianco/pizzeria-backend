<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->unique()->words(2, true),
            'description' => null,
            'notes' => null,
            'price_cents' => fake()->numberBetween(100, 2000),
            'image_path' => null,
            'is_vegan' => false,
            'format' => null,
            'abv' => null,
        ];
    }
}
