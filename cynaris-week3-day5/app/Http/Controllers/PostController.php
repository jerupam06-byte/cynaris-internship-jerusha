<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display a paginated listing of blog posts with optional search and filters.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $posts = Post::query()
            ->search($search)
            ->inCategory($category)
            ->withStatus($status)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $stats = [
            'total' => Post::count(),
            'published' => Post::where('status', 'published')->count(),
            'drafts' => Post::where('status', 'draft')->count(),
            'categories' => Post::distinct('category')->count('category'),
        ];

        return view('posts.index', [
            'posts' => $posts,
            'stats' => $stats,
            'categories' => Post::CATEGORIES,
            'statuses' => Post::STATUSES,
            'filters' => [
                'q' => $search,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Show the form for creating a new blog post.
     */
    public function create(): View
    {
        return view('posts.create', [
            'post' => new Post(['status' => 'published']),
            'categories' => Post::CATEGORIES,
            'statuses' => Post::STATUSES,
        ]);
    }

    /**
     * Store a newly created blog post in storage.
     */
    public function store(StorePostRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['title']);
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        $post = Post::create($validated);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', "Post \"{$post->title}\" was created successfully.");
    }

    /**
     * Display the specified blog post along with adjacent post navigation.
     */
    public function show(Post $post): View
    {
        $previousPost = Post::query()
            ->where('id', '<', $post->id)
            ->orderByDesc('id')
            ->first();

        $nextPost = Post::query()
            ->where('id', '>', $post->id)
            ->orderBy('id')
            ->first();

        $relatedPosts = Post::query()
            ->where('category', $post->category)
            ->whereKeyNot($post->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('posts.show', [
            'post' => $post,
            'previousPost' => $previousPost,
            'nextPost' => $nextPost,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    /**
     * Show the form for editing the specified blog post.
     */
    public function edit(Post $post): View
    {
        return view('posts.edit', [
            'post' => $post,
            'categories' => Post::CATEGORIES,
            'statuses' => Post::STATUSES,
        ]);
    }

    /**
     * Update the specified blog post in storage.
     */
    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['title']);

        if ($validated['status'] === 'published') {
            $validated['published_at'] = $post->published_at ?? now();
        } else {
            $validated['published_at'] = null;
        }

        $post->update($validated);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', "Post \"{$post->title}\" was updated successfully.");
    }

    /**
     * Remove the specified blog post from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $title = $post->title;
        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('success', "Post \"{$title}\" was deleted permanently.");
    }
}
