<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
            'image' => 'storage/products/test.png',
            'heading' => fake()->sentence(3),
            'description' => '<p>'.fake()->paragraph().'</p>',
            'slug' => Str::slug(fake()->unique()->sentence(3)),
        ];
    }
}
