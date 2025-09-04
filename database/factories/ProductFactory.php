<?php

namespace Database\Factories;

use App\Models\User;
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
            'title_ar' => fake()->word,
            'title_en' => fake()->word,
            "description_ar" => fake()->sentence,
            "description_en" => fake()->sentence,
            "price" => rand(100, 1000),
            "discount" => rand(100, 1000),
            "quantity" => rand(100, 1000),
            'user_id' => User::factory()->create()->id,
            'image_url' => fake()->imageUrl
        ];
    }
}
