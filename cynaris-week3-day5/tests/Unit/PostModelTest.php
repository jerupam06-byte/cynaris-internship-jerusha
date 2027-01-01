<?php

namespace Tests\Unit;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_slug_is_generated_automatically_on_save(): void
    {
        $post = Post::create([
            'title' => 'Clean Code Principles for Laravel Developers',
            'author' => 'Jerusha Pamella Felix',
            'category' => 'Laravel',
            'body' => 'Writing readable, well-structured Laravel code improves team velocity and long-term maintainability.',
            'status' => 'published',
        ]);

        $this->assertSame('clean-code-principles-for-laravel-developers', $post->slug);
        $this->assertNotNull($post->published_at);
    }

    public function test_display_excerpt_falls_back_to_body_and_reading_time_has_minimum_of_one(): void
    {
        $post = Post::create([
            'title' => 'Short Post Without Explicit Excerpt',
            'author' => 'Divya Nair',
            'category' => 'Frontend',
            'excerpt' => null,
            'body' => 'Concise article content that demonstrates automatic excerpt truncation and reading time calculation.',
            'status' => 'draft',
        ]);

        $this->assertSame(1, $post->reading_time);
        $this->assertStringStartsWith('Concise article content', $post->display_excerpt);
        $this->assertNull($post->published_at);
    }
}
