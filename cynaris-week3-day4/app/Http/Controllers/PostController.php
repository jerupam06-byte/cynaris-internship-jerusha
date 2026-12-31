<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display posts with eager-loaded comments, query filters, and a live N+1 comparison.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $minComments = (int) $request->query('min_comments', 0);
        $sort = (string) $request->query('sort', 'latest');

        $query = Post::query()
            ->with('comments')
            ->withCount('comments');

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        if ($minComments > 0) {
            $query->has('comments', '>=', $minComments);
        }

        match ($sort) {
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            'most_comments' => $query->orderBy('comments_count', 'desc')->orderBy('id', 'asc'),
            default => $query->orderBy('id', 'asc'),
        };

        $posts = $query->get();

        // Live N+1 query benchmark on all posts (lazy loading vs eager loading).
        $benchmark = $this->measureNPlusOne();

        $postCount = Post::count();
        $commentCount = Comment::count();

        $stats = [
            [
                'label' => 'Total Posts',
                'value' => (string) $postCount,
                'meta' => 'Parent records in posts table',
            ],
            [
                'label' => 'Total Comments',
                'value' => (string) $commentCount,
                'meta' => 'Child records via post_id FK',
            ],
            [
                'label' => 'Total Records',
                'value' => (string) ($postCount + $commentCount),
                'meta' => 'Combined seeded rows',
            ],
            [
                'label' => 'Eager vs Lazy SQL',
                'value' => $benchmark['eager_count'].' vs '.$benchmark['lazy_count'],
                'meta' => 'Queries executed with with()',
            ],
        ];

        return view('posts.index', [
            'pageTitle' => 'Posts & Comments',
            'posts' => $posts,
            'stats' => $stats,
            'search' => $search,
            'minComments' => $minComments,
            'sort' => $sort,
            'benchmark' => $benchmark,
        ]);
    }

    /**
     * Display a single post along with all comments belonging to it.
     */
    public function show(Post $post): View
    {
        $post->load([
            'comments' => fn ($query) => $query->orderBy('id', 'asc'),
        ]);

        return view('posts.show', [
            'pageTitle' => $post->title,
            'post' => $post,
        ]);
    }

    /**
     * Display the live database schema, foreign keys, and relationship summary.
     */
    public function schema(): View
    {
        $postsColumns = Schema::getColumns('posts');
        $commentsColumns = Schema::getColumns('comments');
        $commentForeignKeys = Schema::getForeignKeys('comments');

        $postCount = Post::count();
        $commentCount = Comment::count();

        $driver = DB::connection()->getDriverName();
        $databaseName = DB::connection()->getDatabaseName();

        return view('posts.schema', [
            'pageTitle' => 'Database Schema',
            'postsColumns' => $postsColumns,
            'commentsColumns' => $commentsColumns,
            'commentForeignKeys' => $commentForeignKeys,
            'postCount' => $postCount,
            'commentCount' => $commentCount,
            'driver' => $driver,
            'databaseName' => basename((string) $databaseName),
        ]);
    }

    /**
     * Compare real SQL query counts between lazy loading and eager loading.
     *
     * @return array{
     *     post_count: int,
     *     lazy_count: int,
     *     eager_count: int,
     *     lazy_queries: list<string>,
     *     eager_queries: list<string>
     * }
     */
    private function measureNPlusOne(): array
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $lazyPosts = Post::query()->orderBy('id')->get();
        foreach ($lazyPosts as $lazyPost) {
            $lazyPost->comments->count();
        }
        $lazyLog = DB::getQueryLog();

        DB::flushQueryLog();

        $eagerPosts = Post::query()->with('comments')->orderBy('id')->get();
        foreach ($eagerPosts as $eagerPost) {
            $eagerPost->comments->count();
        }
        $eagerLog = DB::getQueryLog();

        DB::disableQueryLog();

        return [
            'post_count' => $eagerPosts->count(),
            'lazy_count' => count($lazyLog),
            'eager_count' => count($eagerLog),
            'lazy_queries' => array_map(
                static fn (array $entry): string => (string) $entry['query'],
                $lazyLog
            ),
            'eager_queries' => array_map(
                static fn (array $entry): string => (string) $entry['query'],
                $eagerLog
            ),
        ];
    }
}
