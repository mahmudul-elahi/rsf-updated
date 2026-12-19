<?php

namespace Database\Factories;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'image' => 'https://picsum.photos/640/480?random='.random_int(1, 1000),
            'heading' => $this->faker->sentence(3),
            'description' => $this->faker->paragraphs(3, true),
            'client_website' => $this->faker->url(),
            'meta_title' => $this->faker->sentence(5),
            'slug' => Str::slug($this->faker->unique()->sentence(3)),
            'published_at' => now()->subDay(),
        ];
    }

    /**
     * An article saved as a draft, hidden from visitors.
     */
    public function draft(): static
    {
        return $this->state(['published_at' => null]);
    }

    /**
     * An article that goes live on a later day.
     */
    public function scheduled(): static
    {
        return $this->state(['published_at' => now()->addWeek()]);
    }
}
