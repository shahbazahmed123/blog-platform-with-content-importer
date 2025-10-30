<?php

namespace Database\Factories;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BlogPost>
 */
class BlogPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'content' => $this->faker->paragraphs(3, true),
            'status' => $this->faker->randomElement([BlogPost::STATUS_DRAFT, BlogPost::STATUS_PUBLISHED]),
            'source' => 'manual',
            'external_id' => null,
        ];
    }

    /**
     * Indicate that the blog post is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BlogPost::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Indicate that the blog post is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BlogPost::STATUS_DRAFT,
        ]);
    }

    /**
     * Indicate that the blog post was imported from JSONPlaceholder.
     */
    public function fromJsonPlaceholder(): static
    {
        return $this->state(fn (array $attributes) => [
            'source' => 'jsonplaceholder',
            'external_id' => $this->faker->numberBetween(1, 100),
        ]);
    }

    /**
     * Indicate that the blog post was imported from FakeStore.
     */
    public function fromFakeStore(): static
    {
        return $this->state(fn (array $attributes) => [
            'source' => 'fakestore',
            'external_id' => $this->faker->numberBetween(1, 20),
            'title' => 'Product Spotlight: ' . $this->faker->words(3, true),
        ]);
    }
}
