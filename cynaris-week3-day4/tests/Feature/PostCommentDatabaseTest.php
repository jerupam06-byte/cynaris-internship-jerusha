<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use Database\Seeders\PostCommentSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PostCommentDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_posts_and_comments_tables_have_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('posts'));
        $this->assertTrue(Schema::hasColumns('posts', [
            'id', 'title', 'body', 'created_at', 'updated_at',
        ]));

        $this->assertTrue(Schema::hasTable('comments'));
        $this->assertTrue(Schema::hasColumns('comments', [
            'id', 'post_id', 'author_name', 'body', 'created_at', 'updated_at',
        ]));
    }

    public function test_foreign_key_constraint_rejects_invalid_post_id(): void
    {
        $this->expectException(QueryException::class);

        Comment::query()->create([
            'post_id' => 99999,
            'author_name' => 'Test Author',
            'body' => 'Orphan comment should fail foreign key check.',
        ]);
    }

    public function test_deleting_a_post_cascades_to_its_comments(): void
    {
        $post = Post::factory()->create();
        Comment::factory()->count(3)->for($post)->create();

        $this->assertDatabaseCount('posts', 1);
        $this->assertDatabaseCount('comments', 3);

        $post->delete();

        $this->assertDatabaseCount('posts', 0);
        $this->assertDatabaseCount('comments', 0);
    }

    public function test_factories_generate_valid_posts_and_comments(): void
    {
        $post = Post::factory()->create();
        $comment = Comment::factory()->create();

        $this->assertNotEmpty($post->title);
        $this->assertNotEmpty($post->body);
        $this->assertNotEmpty($comment->author_name);
        $this->assertNotEmpty($comment->body);
        $this->assertNotNull($comment->post);
        $this->assertDatabaseHas('posts', ['id' => $comment->post_id]);
    }

    public function test_post_comment_seeder_creates_20_records_and_is_idempotent(): void
    {
        $this->seed(PostCommentSeeder::class);

        $this->assertDatabaseCount('posts', 5);
        $this->assertDatabaseCount('comments', 15);
        $this->assertSame(20, Post::count() + Comment::count());

        // Every comment must belong to an existing post.
        $this->assertSame(
            0,
            Comment::query()->whereDoesntHave('post')->count()
        );

        // Re-running the seeder should not duplicate records.
        $this->seed(PostCommentSeeder::class);
        $this->assertDatabaseCount('posts', 5);
        $this->assertDatabaseCount('comments', 15);
    }

    public function test_eloquent_has_many_and_belongs_to_relationships(): void
    {
        $post = Post::factory()->create(['title' => 'Relationship Test Post']);
        $comments = Comment::factory()->count(2)->for($post)->create();

        $this->assertCount(2, $post->comments);
        $this->assertEqualsCanonicalizing(
            $comments->pluck('id')->all(),
            $post->comments->pluck('id')->all()
        );

        $firstComment = $comments->first();
        $this->assertNotNull($firstComment);
        $this->assertTrue($firstComment->post->is($post));
    }

    public function test_where_order_by_and_conditional_queries_work(): void
    {
        $alpha = Post::factory()->create(['title' => 'Alpha Migrations']);
        $beta = Post::factory()->create(['title' => 'Beta Eloquent Guide']);
        $gamma = Post::factory()->create(['title' => 'Gamma Eloquent Tips']);

        Comment::factory()->count(3)->for($beta)->create();
        Comment::factory()->count(1)->for($alpha)->create();
        Comment::factory()->count(4)->for($gamma)->create();

        $filtered = Post::query()
            ->where('title', 'like', '%Eloquent%')
            ->orderBy('title', 'asc')
            ->pluck('title')
            ->all();

        $this->assertSame([
            'Beta Eloquent Guide',
            'Gamma Eloquent Tips',
        ], $filtered);

        $popularIds = Post::query()
            ->has('comments', '>=', 3)
            ->orderBy('id', 'asc')
            ->pluck('id')
            ->all();

        $this->assertSame([$beta->id, $gamma->id], $popularIds);
    }

    public function test_eager_loading_prevents_n_plus_one_queries(): void
    {
        $this->seed(PostCommentSeeder::class);

        // Measure lazy loading (1 query for posts + 5 queries for comments = 6)
        DB::flushQueryLog();
        DB::enableQueryLog();
        $lazyPosts = Post::query()->orderBy('id')->get();
        foreach ($lazyPosts as $post) {
            $post->comments->count();
        }
        $lazyQueryCount = count(DB::getQueryLog());

        // Measure eager loading (1 query for posts + 1 WHERE IN query for comments = 2)
        DB::flushQueryLog();
        $eagerPosts = Post::query()->with('comments')->orderBy('id')->get();
        foreach ($eagerPosts as $post) {
            $post->comments->count();
        }
        $eagerQueryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertSame(6, $lazyQueryCount);
        $this->assertSame(2, $eagerQueryCount);
        $this->assertLessThan($lazyQueryCount, $eagerQueryCount);
    }

    public function test_posts_pages_and_schema_routes_render_successfully(): void
    {
        $this->seed(PostCommentSeeder::class);
        $post = Post::query()->firstOrFail();

        $this->get('/posts')
            ->assertOk()
            ->assertSee('Posts &amp; Comments Explorer', false)
            ->assertSee($post->title)
            ->assertSee('Live N+1 Query Comparison');

        $this->get('/posts?q=Eloquent&sort=title_asc')
            ->assertOk()
            ->assertSee('Eloquent');

        $this->get("/posts/{$post->id}")
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee('Comments (');

        $this->get('/posts/99999')->assertNotFound();

        $this->get('/posts/schema')
            ->assertOk()
            ->assertSee('Database Tables &amp; Relationships', false)
            ->assertSee('CASCADE');
    }

    public function test_demo_queries_artisan_command_succeeds(): void
    {
        $this->seed(PostCommentSeeder::class);

        $this->artisan('demo:queries')
            ->expectsOutputToContain('5 posts, 15 comments (20 records total)')
            ->expectsOutputToContain('Lazy loading  (N+1): 6 SQL queries executed')
            ->expectsOutputToContain('Eager loading (with): 2 SQL queries executed')
            ->assertSuccessful();
    }
}
