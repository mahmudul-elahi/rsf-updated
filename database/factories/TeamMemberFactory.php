<?php

namespace Database\Factories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role' => fake()->jobTitle(),
            'summary' => fake()->sentence(),
            'is_published' => true,
            'has_profile' => false,
            'slug' => Str::slug(fake()->unique()->sentence(3)),
        ];
    }

    public function hidden(): static
    {
        return $this->state(['is_published' => false]);
    }

    public function author(): static
    {
        return $this->state(['has_profile' => true]);
    }
}
