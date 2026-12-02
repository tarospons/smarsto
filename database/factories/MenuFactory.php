<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(),
            'price' => fake()->randomElement([5000, 8000, 10000, 14000, 18000, 22000]),
            'image_url' => null,
            'current_stock' => fake()->numberBetween(11, 40),
            'is_available' => true,
        ];
    }

    /**
     * Indicate that the menu has run out of stock.
     */
    public function soldOut(): static
    {
        return $this->state(fn (array $attributes): array => [
            'current_stock' => 0,
        ]);
    }

    /**
     * Indicate that only a few portions remain.
     */
    public function lowStock(): static
    {
        return $this->state(fn (array $attributes): array => [
            'current_stock' => fake()->numberBetween(1, Menu::LOW_STOCK_THRESHOLD),
        ]);
    }
}
