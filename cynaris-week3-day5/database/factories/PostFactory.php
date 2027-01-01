<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(rand(4, 7)), '.');
        $status = fake()->randomElement(['published', 'published', 'published', 'draft']);
        $paragraphs = fake()->paragraphs(rand(3, 5));

        return [
            'title' => Str::limit($title, 140, ''),
            'slug' => Str::slug(Str::limit($title, 140, '')),
            'author' => fake()->name(),
            'category' => fake()->randomElement(Post::CATEGORIES),
            'excerpt' => Str::limit(fake()->sentence(16), 240, ''),
            'body' => implode("\n\n", $paragraphs),
            'status' => $status,
            'published_at' => $status === 'published' ? fake()->dateTimeBetween('-45 days', 'now') : null,
        ];
    }

    /**
     * Indicate that the post is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'published',
            'published_at' => now()->subDays(rand(0, 30)),
        ]);
    }

    /**
     * Indicate that the post is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }
}
