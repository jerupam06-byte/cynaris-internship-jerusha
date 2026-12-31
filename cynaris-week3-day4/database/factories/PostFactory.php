<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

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
        $title = rtrim(fake()->sentence(fake()->numberBetween(3, 6)), '.');

        return [
            'title' => $title,
            'body' => implode("\n\n", fake()->paragraphs(3)),
        ];
    }
}
