<?php

namespace Database\Factories;

use App\Models\Accessibility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Accessibility>
 */
class AccessibilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'image' => 'accessibilities/test.jpg',
            'heading' => fake()->sentence(3),
            'description' => fake()->paragraphs(3, true),
            'meta_title' => fake()->sentence(5),
            'meta_description' => fake()->sentence(10),
            'slug' => Str::slug(fake()->unique()->sentence(3)),
        ];
    }
}
