<?php

namespace Database\Factories;

use App\Enums\MenuSection;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'section' => MenuSection::Pizzas,
            'name' => fake()->unique()->words(2, true),
            'is_white' => false,
            'position' => 0,
        ];
    }
}
