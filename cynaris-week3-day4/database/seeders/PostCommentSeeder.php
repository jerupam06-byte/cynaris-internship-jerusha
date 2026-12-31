<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Seeder;

class PostCommentSeeder extends Seeder
{
    /**
     * Seed 5 posts and 15 associated comments (20 records total).
     *
     * Kept separate from DatabaseSeeder and ProductSeeder so existing
     * Week 3 Day 3 seeders remain completely unchanged.
     */
    public function run(): void
    {
        if (Post::query()->exists() || Comment::query()->exists()) {
            $this->command?->info(
                'Skipping PostCommentSeeder: posts/comments already seeded ('
                .Post::count().' posts, '.Comment::count().' comments).'
            );

            return;
        }

        // Distribution sums to 15 comments across 5 posts = 20 total records.
        $commentsPerPost = [4, 3, 4, 2, 2];

        $sampleTitles = [
            'Mastering Laravel Migrations and Schema Design',
            'Understanding Eloquent hasMany and belongsTo Relationships',
            'Solving the N+1 Query Problem with Eager Loading',
            'Building Clean Factories and Database Seeders',
            'Practical Eloquent Query Filtering with where and orderBy',
        ];

        foreach ($sampleTitles as $index => $title) {
            $post = Post::factory()->create([
                'title' => $title,
            ]);

            Comment::factory()
                ->count($commentsPerPost[$index])
                ->for($post)
                ->create();
        }

        $postCount = Post::count();
        $commentCount = Comment::count();
        $total = $postCount + $commentCount;

        $this->command?->info(
            "Seeded {$postCount} posts and {$commentCount} comments ({$total} records total)."
        );
    }
}
