<?php

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('demo:queries', function () {
    $this->info('=== Cynaris Week 3 Day 4: Eloquent Query Examples ===');
    $this->newLine();

    $postCount = Post::count();
    $commentCount = Comment::count();
    $this->line("Database Totals: {$postCount} posts, {$commentCount} comments (".($postCount + $commentCount).' records total)');
    $this->newLine();

    // 1. where()
    $this->info('1. where() — Filter posts whose title contains "Eloquent":');
    $eloquentPosts = Post::query()->where('title', 'like', '%Eloquent%')->get(['id', 'title']);
    foreach ($eloquentPosts as $post) {
        $this->line("   [Post #{$post->id}] {$post->title}");
    }
    $this->newLine();

    // 2. orderBy()
    $this->info('2. orderBy() — List all posts sorted alphabetically by title:');
    $sortedPosts = Post::query()->orderBy('title', 'asc')->get(['id', 'title']);
    foreach ($sortedPosts as $post) {
        $this->line("   [Post #{$post->id}] {$post->title}");
    }
    $this->newLine();

    // 3. with() — Retrieve posts with their comments (eager loading)
    $this->info('3. with() — Retrieve posts with eager-loaded comments:');
    $postsWithComments = Post::query()->with('comments')->orderBy('id')->get();
    foreach ($postsWithComments as $post) {
        $this->line("   [Post #{$post->id}] {$post->title} ({$post->comments->count()} comments)");
    }
    $this->newLine();

    // 4. Comments belonging to a particular post
    $firstPost = Post::query()->orderBy('id')->first();
    if ($firstPost !== null) {
        $this->info("4. Comments belonging to Post #{$firstPost->id} (\"{$firstPost->title}\"):");
        $comments = Comment::query()->where('post_id', $firstPost->id)->orderBy('id')->get();
        foreach ($comments as $comment) {
            $this->line("   [Comment #{$comment->id}] {$comment->author_name}: ".substr($comment->body, 0, 70).'...');
        }
        $this->newLine();
    }

    // 5. Filtering posts based on conditions (has >= 3 comments)
    $this->info('5. Conditional Filter — Posts with 3 or more comments:');
    $popularPosts = Post::query()
        ->withCount('comments')
        ->has('comments', '>=', 3)
        ->orderBy('comments_count', 'desc')
        ->get(['id', 'title']);
    foreach ($popularPosts as $post) {
        $this->line("   [Post #{$post->id}] {$post->title} ({$post->comments_count} comments)");
    }
    $this->newLine();

    // 6. N+1 Query Problem Comparison
    $this->info('6. N+1 Query Problem Comparison (Lazy Loading vs Eager Loading):');

    DB::flushQueryLog();
    DB::enableQueryLog();
    $lazyPosts = Post::query()->orderBy('id')->get();
    foreach ($lazyPosts as $p) {
        $p->comments->count();
    }
    $lazyCount = count(DB::getQueryLog());

    DB::flushQueryLog();
    $eagerPosts = Post::query()->with('comments')->orderBy('id')->get();
    foreach ($eagerPosts as $p) {
        $p->comments->count();
    }
    $eagerCount = count(DB::getQueryLog());
    DB::disableQueryLog();

    $this->line("   Lazy loading  (N+1): {$lazyCount} SQL queries executed (1 for posts + {$lazyPosts->count()} for comments)");
    $this->line("   Eager loading (with): {$eagerCount} SQL queries executed (1 for posts + 1 WHERE IN for comments)");
})->purpose('Demonstrate Eloquent where(), orderBy(), with(), relationships, and N+1 comparison');
