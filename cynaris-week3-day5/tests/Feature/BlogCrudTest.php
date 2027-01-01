<?php

namespace Tests\Feature;

use App\Models\Post;
use Database\Seeders\PostSeeder;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BlogCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_index_routes_render_posts(): void
    {
        $post = Post::factory()->published()->create([
            'title' => 'First Featured Blog Post',
            'author' => 'Jerusha Pamella Felix',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Cynaris Journal')
            ->assertSee($post->title)
            ->assertSee($post->author);

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee($post->title);
    }

    public function test_index_renders_empty_state_when_no_posts_exist(): void
    {
        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('No blog posts found')
            ->assertSee('Write Your First Post');
    }

    public function test_create_form_renders_with_csrf_protection(): void
    {
        $this->get(route('posts.create'))
            ->assertOk()
            ->assertSee('Create New Blog Post')
            ->assertSee('name="_token"', false)
            ->assertSee('action="'.route('posts.store').'"', false);
    }

    public function test_user_can_create_published_blog_post_and_it_persists(): void
    {
        $payload = [
            'title' => 'Mastering Laravel Form Requests',
            'author' => 'Jerusha Pamella Felix',
            'category' => 'Laravel',
            'excerpt' => 'How dedicated Form Request classes keep controllers lean and maintainable.',
            'body' => 'Form Requests encapsulate validation rules, authorization logic, and custom error messages cleanly outside controllers.',
            'status' => 'published',
        ];

        $response = $this->post(route('posts.store'), $payload);

        $post = Post::where('title', $payload['title'])->firstOrFail();

        $response->assertRedirect(route('posts.show', $post));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => $payload['title'],
            'slug' => Str::slug($payload['title']),
            'author' => $payload['author'],
            'category' => 'Laravel',
            'status' => 'published',
        ]);
        $this->assertNotNull($post->published_at);

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee($payload['title'])
            ->assertSee($payload['body'])
            ->assertSee('was created successfully');
    }

    public function test_user_can_create_draft_post_without_published_at(): void
    {
        $response = $this->post(route('posts.store'), [
            'title' => 'Upcoming Draft Architecture Guide',
            'author' => 'Arun Kumar',
            'category' => 'DevOps',
            'excerpt' => '',
            'body' => 'This draft explores forward-compatible database migrations and zero-downtime deployment patterns.',
            'status' => 'draft',
        ]);

        $post = Post::where('title', 'Upcoming Draft Architecture Guide')->firstOrFail();

        $response->assertRedirect(route('posts.show', $post));
        $this->assertSame('draft', $post->status);
        $this->assertNull($post->published_at);
    }

    public function test_show_page_displays_post_and_returns_404_for_missing_post(): void
    {
        $post = Post::factory()->published()->create([
            'title' => 'Viewing Individual Blog Post',
            'category' => 'PHP',
        ]);

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee($post->slug)
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee('name="_token"', false);

        $this->get('/posts/99999')->assertNotFound();
    }

    public function test_edit_form_and_update_workflow_work_including_same_title(): void
    {
        $post = Post::factory()->published()->create([
            'title' => 'Original Post Title Here',
            'author' => 'Meera Krishnan',
            'category' => 'Databases',
            'body' => 'Initial body content that is definitely longer than twenty characters.',
        ]);

        $this->get(route('posts.edit', $post))
            ->assertOk()
            ->assertSee('Edit Blog Post')
            ->assertSee($post->title)
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('name="_token"', false);

        // Updating while keeping the exact same title must pass unique rule ignore()
        $response = $this->put(route('posts.update', $post), [
            'title' => 'Original Post Title Here',
            'author' => 'Meera K.',
            'category' => 'Testing',
            'excerpt' => 'Updated excerpt describing our database and testing coverage.',
            'body' => 'Updated body content verifying that the Eloquent model persists edits properly.',
            'status' => 'draft',
        ]);

        $response->assertRedirect(route('posts.show', $post));
        $response->assertSessionHas('success');

        $post->refresh();
        $this->assertSame('Meera K.', $post->author);
        $this->assertSame('Testing', $post->category);
        $this->assertSame('draft', $post->status);
        $this->assertNull($post->published_at);
    }

    public function test_user_can_delete_blog_post(): void
    {
        $post = Post::factory()->published()->create([
            'title' => 'Temporary Post To Remove',
        ]);

        $response = $this->delete(route('posts.destroy', $post));

        $response->assertRedirect(route('posts.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_store_validation_enforces_required_rules(): void
    {
        $response = $this->from(route('posts.create'))
            ->post(route('posts.store'), []);

        $response->assertRedirect(route('posts.create'));
        $response->assertSessionHasErrors(['title', 'author', 'category', 'body', 'status']);
    }

    public function test_store_validation_enforces_min_and_max_rules(): void
    {
        // Too short (min rules)
        $minResponse = $this->from(route('posts.create'))
            ->post(route('posts.store'), [
                'title' => 'Hi',
                'author' => 'A',
                'category' => 'Laravel',
                'excerpt' => 'Short',
                'body' => 'Too short body.',
                'status' => 'published',
            ]);

        $minResponse->assertSessionHasErrors(['title', 'author', 'excerpt', 'body']);

        // Too long (max rules)
        $maxResponse = $this->from(route('posts.create'))
            ->post(route('posts.store'), [
                'title' => str_repeat('a', 151),
                'author' => str_repeat('b', 101),
                'category' => 'Laravel',
                'excerpt' => str_repeat('c', 256),
                'body' => str_repeat('d', 10001),
                'status' => 'published',
            ]);

        $maxResponse->assertSessionHasErrors(['title', 'author', 'excerpt', 'body']);
    }

    public function test_store_and_update_validation_enforce_unique_title_and_slug(): void
    {
        $first = Post::factory()->published()->create(['title' => 'Unique Laravel Title']);
        $second = Post::factory()->published()->create(['title' => 'Second Distinct Title']);

        // Creating with duplicate title fails
        $this->from(route('posts.create'))
            ->post(route('posts.store'), [
                'title' => 'Unique Laravel Title',
                'author' => 'Jerusha',
                'category' => 'Laravel',
                'body' => 'Valid body content containing more than twenty characters.',
                'status' => 'published',
            ])
            ->assertRedirect(route('posts.create'))
            ->assertSessionHasErrors(['title']);

        // Creating with different casing/punctuation that produces same slug fails
        $this->from(route('posts.create'))
            ->post(route('posts.store'), [
                'title' => 'Unique   Laravel   Title!',
                'author' => 'Jerusha',
                'category' => 'Laravel',
                'body' => 'Valid body content containing more than twenty characters.',
                'status' => 'published',
            ])
            ->assertSessionHasErrors(['slug']);

        // Updating second post to collide with first post fails
        $this->from(route('posts.edit', $second))
            ->put(route('posts.update', $second), [
                'title' => $first->title,
                'author' => 'Jerusha',
                'category' => 'Laravel',
                'body' => 'Valid body content containing more than twenty characters.',
                'status' => 'published',
            ])
            ->assertRedirect(route('posts.edit', $second))
            ->assertSessionHasErrors(['title']);
    }

    public function test_validation_rejects_invalid_category_and_status(): void
    {
        $this->post(route('posts.store'), [
            'title' => 'Valid Title For Invalid Enum Test',
            'author' => 'Jerusha',
            'category' => 'UnknownCategory',
            'body' => 'Valid body content containing more than twenty characters.',
            'status' => 'archived',
        ])->assertSessionHasErrors(['category', 'status']);
    }

    public function test_blade_displays_validation_errors_and_preserves_old_input(): void
    {
        $this->followingRedirects()
            ->from(route('posts.create'))
            ->post(route('posts.store'), [
                'title' => 'Bad',
                'author' => 'Preserved Author Name',
                'category' => 'Laravel',
                'body' => 'short',
                'status' => 'published',
            ])
            ->assertOk()
            ->assertSee('The post title must be at least 5 characters long.')
            ->assertSee('The post content must be at least 20 characters long.')
            ->assertSee('Preserved Author Name');
    }

    public function test_seeder_is_idempotent_and_pagination_splits_14_posts_into_3_pages(): void
    {
        $this->seed(PostSeeder::class);
        $this->seed(PostSeeder::class);

        $this->assertDatabaseCount('posts', 14);

        $page1 = $this->get(route('posts.index'))->assertOk();
        $page1->assertSee('Page 1 of 3');
        $this->assertCount(6, $page1->viewData('posts')->items());

        $page2 = $this->get(route('posts.index', ['page' => 2]))->assertOk();
        $page2->assertSee('Page 2 of 3');
        $this->assertCount(6, $page2->viewData('posts')->items());

        $page3 = $this->get(route('posts.index', ['page' => 3]))->assertOk();
        $page3->assertSee('Page 3 of 3');
        $this->assertCount(2, $page3->viewData('posts')->items());
    }

    public function test_search_category_and_status_filters_preserve_query_string(): void
    {
        $this->seed(PostSeeder::class);

        $laravelResponse = $this->get(route('posts.index', ['category' => 'Laravel']))
            ->assertOk();
        foreach ($laravelResponse->viewData('posts') as $post) {
            $this->assertSame('Laravel', $post->category);
        }

        $draftResponse = $this->get(route('posts.index', ['status' => 'draft']))
            ->assertOk();
        $this->assertCount(2, $draftResponse->viewData('posts')->items());

        $searchResponse = $this->get(route('posts.index', ['q' => 'CSRF']))
            ->assertOk()
            ->assertSee('Protecting Web Forms with Laravel CSRF Middleware');
        $this->assertGreaterThanOrEqual(1, $searchResponse->viewData('posts')->total());

        // Pagination link keeps active query string
        Post::factory()->count(8)->published()->create(['category' => 'Laravel']);
        $paginatedFilter = $this->get(route('posts.index', ['category' => 'Laravel']))
            ->assertOk();
        $nextUrl = $paginatedFilter->viewData('posts')->nextPageUrl();
        $this->assertNotNull($nextUrl);
        $this->assertStringContainsString('category=Laravel', $nextUrl);
    }

    public function test_csrf_middleware_is_registered_on_web_routes(): void
    {
        $kernel = app(\Illuminate\Contracts\Http\Kernel::class);
        $webMiddleware = $kernel->getMiddlewareGroups()['web'] ?? [];

        $hasCsrf = in_array(PreventRequestForgery::class, $webMiddleware, true)
            || in_array(ValidateCsrfToken::class, $webMiddleware, true);

        $this->assertTrue($hasCsrf, 'Expected CSRF protection middleware in the web middleware group.');

        $storeRoute = app('router')->getRoutes()->getByName('posts.store');
        $this->assertNotNull($storeRoute);
        $this->assertContains('web', $storeRoute->gatherMiddleware());
    }
}
