<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    /**
     * Available blog post categories.
     *
     * @var array<int, string>
     */
    public const CATEGORIES = [
        'Laravel',
        'PHP',
        'Databases',
        'Frontend',
        'Testing',
        'DevOps',
    ];

    /**
     * Available blog post statuses.
     *
     * @var array<int, string>
     */
    public const STATUSES = [
        'published' => 'Published',
        'draft' => 'Draft',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'author',
        'category',
        'excerpt',
        'body',
        'status',
        'published_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /**
     * Boot model events to keep slug and published_at consistent.
     */
    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            if ($post->isDirty('title') || blank($post->slug)) {
                $post->slug = Str::slug($post->title);
            }

            if ($post->status === 'published' && $post->published_at === null) {
                $post->published_at = now();
            }

            if ($post->status === 'draft') {
                $post->published_at = null;
            }
        });
    }

    /**
     * Scope posts by search keyword across title, excerpt, body, and author.
     *
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $like = '%'.$term.'%';

        return $query->where(function (Builder $sub) use ($like): void {
            $sub->where('title', 'like', $like)
                ->orWhere('author', 'like', $like)
                ->orWhere('category', 'like', $like)
                ->orWhere('excerpt', 'like', $like)
                ->orWhere('body', 'like', $like);
        });
    }

    /**
     * Scope posts to a specific category.
     *
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopeInCategory(Builder $query, ?string $category): Builder
    {
        if (blank($category)) {
            return $query;
        }

        return $query->where('category', $category);
    }

    /**
     * Scope posts to a specific publication status.
     *
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopeWithStatus(Builder $query, ?string $status): Builder
    {
        if (! array_key_exists((string) $status, self::STATUSES)) {
            return $query;
        }

        return $query->where('status', $status);
    }

    /**
     * Get the short summary displayed on listing cards.
     */
    public function getDisplayExcerptAttribute(): string
    {
        if (filled($this->excerpt)) {
            return $this->excerpt;
        }

        return Str::limit(strip_tags($this->body), 155);
    }

    /**
     * Estimate reading time in minutes based on word count.
     */
    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->body));

        return max(1, (int) ceil($words / 200));
    }

    /**
     * Get the formatted date shown in the UI.
     */
    public function getDisplayDateAttribute(): string
    {
        $date = $this->published_at ?? $this->created_at;

        return $date ? $date->format('M j, Y') : 'Unscheduled';
    }
}
