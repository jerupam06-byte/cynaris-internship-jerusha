# Cynaris Database Integration — Posts & Comments

**Cynaris Full Stack Development Internship — Week 3, Day 4: Database Integration**

A working Laravel database integration project extending the Week 3 Day 2–3 application (while keeping `cynaris-week3-day2/` and `cynaris-week3-day3/` completely untouched). It implements normalized `posts` and `comments` migrations with cascading foreign keys, Eloquent `hasMany` / `belongsTo` relationships, Faker-backed factories, a dedicated idempotent seeder (20 total records), practical query examples, a live N+1 query comparison, and automated PHPUnit verification.

![Posts & Comments Explorer and Live N+1 Query Comparison](screenshots/02-posts-and-nplusone.png)

---

## 1. Task Overview

- Created two Laravel database migrations (`posts` and `comments`) with foreign key constraints and `ON DELETE CASCADE`.
- Built `Post` and `Comment` Eloquent models with `$fillable` mass-assignment protection and `hasMany()` / `belongsTo()` relationships.
- Created `PostFactory`, `CommentFactory`, and a dedicated `PostCommentSeeder` that seeds **5 posts + 15 comments (20 records total)** without modifying `DatabaseSeeder` or `ProductSeeder`.
- Demonstrated practical Eloquent queries (`where()`, `orderBy()`, `with()`, `has()`, relationship traversal) in both an Artisan CLI command (`php artisan demo:queries`) and live web pages (`/posts`, `/posts/{post}`, `/posts/schema`).
- Measured and documented the **N+1 query problem** showing a drop from **6 SQL queries** (lazy loading) to **2 SQL queries** (eager loading with `with('comments')`).
- Verified migrations, foreign keys, cascade delete, seeding idempotency, relationships, queries, eager loading, and existing Day 2–3 pages with **30 passing PHPUnit tests (181 assertions)**.

---

## 2. Database Structure

![Live Database Tables & Relationships](screenshots/01-database-schema.png)

### `posts` Table

| Column | Type | Nullable | Constraints / Notes |
| :--- | :--- | :--- | :--- |
| `id` | `integer` (bigint unsigned) | NO | Primary Key, Auto Increment |
| `title` | `varchar(255)` | NO | Post title |
| `body` | `text` | NO | Full post body content |
| `created_at` | `datetime` | YES | Managed by `$table->timestamps()` |
| `updated_at` | `datetime` | YES | Managed by `$table->timestamps()` |

### `comments` Table

| Column | Type | Nullable | Constraints / Notes |
| :--- | :--- | :--- | :--- |
| `id` | `integer` (bigint unsigned) | NO | Primary Key, Auto Increment |
| `post_id` | `integer` (bigint unsigned) | NO | Foreign Key → `posts(id)` `ON DELETE CASCADE` |
| `author_name` | `varchar(255)` | NO | Name of the comment author |
| `body` | `text` | NO | Comment content |
| `created_at` | `datetime` | YES | Managed by `$table->timestamps()` |
| `updated_at` | `datetime` | YES | Managed by `$table->timestamps()` |

### Relationship Summary

- **One-to-Many (1 : N):** One `Post` has many `Comment` records; each `Comment` belongs to one `Post`.
- **Cascading Behavior:** Deleting a post automatically deletes all of its associated comments via `cascadeOnDelete()`.
- **Referential Integrity:** Inserting a comment with a non-existent `post_id` is rejected by SQLite's foreign key constraint (verified in `PostCommentDatabaseTest::test_foreign_key_constraint_rejects_invalid_post_id`).

---

## 3. Migration Explanation

Two timestamped migration files follow standard Laravel naming conventions and run in dependency order:

1. **`database/migrations/2026_12_31_000001_create_posts_table.php`**
   - Creates the parent `posts` table first so it exists before any foreign key references it.
   - Defines `id()`, `string('title')`, `text('body')`, and `timestamps()`.
   - Reverses cleanly with `Schema::dropIfExists('posts')`.

2. **`database/migrations/2026_12_31_000002_create_comments_table.php`**
   - Creates the child `comments` table.
   - Defines the foreign key with Laravel's fluent helper:
     ```php
     $table->foreignId('post_id')
         ->constrained('posts')
         ->cascadeOnDelete();
     ```
   - `constrained('posts')` references `posts.id`, and `cascadeOnDelete()` adds `ON DELETE CASCADE`.
   - Reverses cleanly with `Schema::dropIfExists('comments')`.

SQLite foreign key enforcement is enabled in `config/database.php` (`'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true)`).

---

## 4. Eloquent Relationships

### `app/Models/Post.php`

```php
protected $fillable = [
    'title',
    'body',
];

public function comments(): HasMany
{
    return $this->hasMany(Comment::class);
}
```

### `app/Models/Comment.php`

```php
protected $fillable = [
    'post_id',
    'author_name',
    'body',
];

public function post(): BelongsTo
{
    return $this->belongsTo(Post::class);
}
```

- `$fillable` enables safe mass assignment while protecting unlisted attributes.
- `hasMany(Comment::class)` lets you fetch all comments for a post via `$post->comments`.
- `belongsTo(Post::class)` lets you navigate back to the parent post via `$comment->post`.

![Post Detail and Related Comments](screenshots/03-post-detail-comments.png)

---

## 5. Factories and Seeder Explanation

### Factories

- **`database/factories/PostFactory.php`**
  - Generates realistic multi-paragraph post content using `fake()->paragraphs(3)` and clean titles without overflow risk using `rtrim(fake()->sentence(fake()->numberBetween(3, 6)), '.')`.
- **`database/factories/CommentFactory.php`**
  - Generates realistic author names (`fake()->name()`) and comment text (`fake()->paragraph(2)`).
  - Defaults `'post_id' => Post::factory()`, so even standalone `Comment::factory()->create()` calls produce a valid foreign key reference.

### Dedicated Seeder (`database/seeders/PostCommentSeeder.php`)

- **Does not modify or break** the existing `DatabaseSeeder.php` or `ProductSeeder.php`.
- Seeds **5 posts** with curated Laravel database topics and **15 associated comments** using the distribution `[4, 3, 4, 2, 2]` — **20 fake records total**.
- Every comment is created using `Comment::factory()->count($count)->for($post)->create()` so all `post_id` foreign keys are guaranteed valid.
- Includes an idempotency guard (`if (Post::query()->exists() || Comment::query()->exists())`) so re-running the seeder never duplicates records beyond 20.

![Migrations and Seeding Terminal Output](screenshots/05-migrations-and-seeding.png)

---

## 6. Eloquent Query Examples

All examples below are implemented and executable via `php artisan demo:queries` and interactively on `/posts`.

### 1. `where()` — Filter posts by keyword

```php
$eloquentPosts = Post::query()
    ->where('title', 'like', '%Eloquent%')
    ->get(['id', 'title']);
```

### 2. `orderBy()` — Sort posts alphabetically

```php
$sortedPosts = Post::query()
    ->orderBy('title', 'asc')
    ->get(['id', 'title']);
```

### 3. `with()` — Retrieve posts with their comments (eager loading)

```php
$postsWithComments = Post::query()
    ->with('comments')
    ->orderBy('id')
    ->get();
```

### 4. Retrieve comments belonging to a particular post

```php
$post = Post::findOrFail(1);

// Via Eloquent relationship (ordered)
$comments = $post->comments()->orderBy('id')->get();

// Or via Comment model directly
$comments = Comment::query()
    ->where('post_id', $post->id)
    ->orderBy('id')
    ->get();
```

### 5. Filter posts based on conditions (`has()` + `withCount()`)

```php
$popularPosts = Post::query()
    ->withCount('comments')
    ->has('comments', '>=', 3)
    ->orderBy('comments_count', 'desc')
    ->get(['id', 'title']);
```

![Filtered Eloquent Query Results in Browser](screenshots/04-filtered-query.png)

![Eloquent Query Demo Terminal Output](screenshots/06-eloquent-query-demo.png)

---

## 7. The N+1 Query Problem

### What is the N+1 query problem?

The **N+1 query problem** occurs when an application executes **1 query** to fetch a list of `N` parent records (e.g., 5 posts), and then executes **N additional queries** (one per record) to fetch each parent's related child records (e.g., each post's comments). Total queries executed = **N + 1**.

### Why does it happen?

By default, Eloquent uses **lazy loading** when you access a relationship property inside a loop. Eloquent does not know ahead of time that you will need every post's comments, so it runs a separate `SELECT` query every time `$post->comments` is accessed.

### Lazy Loading vs. Eager Loading

- **Lazy loading:** Defers loading related records until the relationship property is accessed. Convenient for a single model, but creates N+1 queries inside loops.
- **Eager loading:** Tells Eloquent up front to fetch all related records in a single batched query using `WHERE post_id IN (...)` and attach them to their parents in memory.

### How does `with()` solve the problem?

Calling `with('comments')` loads all parent posts in **1 query**, collects their IDs, and fetches all matching comments in **1 additional query**. No matter how large `N` grows (5 posts or 500 posts), Eloquent still runs only **2 queries**.

### Before (Lazy Loading — 6 SQL queries for 5 posts)

```php
// Query 1: SELECT * FROM "posts" ORDER BY "id" ASC
$posts = Post::query()->orderBy('id')->get();

foreach ($posts as $post) {
    // Runs 1 extra query PER post (5 extra queries!)
    // SELECT * FROM "comments" WHERE "comments"."post_id" = ? AND "comments"."post_id" IS NOT NULL
    echo $post->title . ' (' . $post->comments->count() . " comments)\n";
}
```

### After (Eager Loading with `with()` — 2 SQL queries for 5 posts)

```php
// Query 1: SELECT * FROM "posts" ORDER BY "id" ASC
// Query 2: SELECT * FROM "comments" WHERE "comments"."post_id" IN (1, 2, 3, 4, 5)
$posts = Post::query()->with('comments')->orderBy('id')->get();

foreach ($posts as $post) {
    // Uses already-loaded comments from memory — 0 extra queries!
    echo $post->title . ' (' . $post->comments->count() . " comments)\n";
}
```

### Measured Results on This Project

| Strategy | Formula (N = 5 posts) | SQL Queries Executed |
| :--- | :--- | :--- |
| Lazy Loading (`Post::all()`) | `1 + N` | **6 queries** |
| Eager Loading (`Post::with('comments')->get()`) | `1 + 1` | **2 queries** |

---

## 8. Commands to Run the Implementation

```powershell
cd cynaris-week3-day4

# Copy environment template and generate app key (first time only)
Copy-Item .env.example .env
php artisan key:generate

# Ensure SQLite database file exists and run all migrations
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan migrate

# Run the dedicated Week 3 Day 4 seeder (5 posts + 15 comments = 20 records)
php artisan db:seed --class=PostCommentSeeder

# Optional: also seed Day 3 product catalog (existing seeders preserved)
php artisan db:seed --class=ProductSeeder

# Inspect migration status
php artisan migrate:status

# Run the Eloquent query & N+1 comparison demo command
php artisan demo:queries

# Run the full PHPUnit test suite
php vendor/bin/phpunit --testdox

# Start the local web server
php artisan serve
```

Then open in your browser:
- `http://127.0.0.1:8000/posts` — Posts & Comments Explorer with live query filters and N+1 comparison
- `http://127.0.0.1:8000/posts/1` — Single post with eager-loaded comments (route model binding)
- `http://127.0.0.1:8000/posts/schema` — Live database schema & foreign key inspector
- `http://127.0.0.1:8000/products` — Preserved Week 3 Day 3 Product Management CRUD

---

## 9. Testing Results

Executed `php vendor/bin/phpunit --testdox` (PHP `8.3.38`, SQLite `:memory:`):

- **Result:** `OK (30 tests, 181 assertions)` — **30 passed, 0 failed**
- **Duration:** `18.79s` (memory: `58.00 MB`)

### Test Breakdown

- **`PostCommentDatabaseTest` (10 tests — Week 3 Day 4):**
  - `posts` and `comments` tables have expected columns
  - Foreign key constraint rejects invalid `post_id`
  - Deleting a post cascades to its comments
  - Factories generate valid posts and comments
  - `PostCommentSeeder` creates 20 records (5 posts, 15 comments) and is idempotent
  - Eloquent `hasMany` and `belongsTo` relationships return expected records
  - `where()`, `orderBy()`, and conditional `has()` queries work
  - Eager loading prevents N+1 queries (2 queries vs 6 queries)
  - `/posts`, `/posts/{post}`, `/posts/schema` routes return 200 OK (and 404 on invalid post ID)
  - `demo:queries` Artisan command succeeds with expected output
- **`ProductCrudTest` (10 tests — Week 3 Day 3 preserved):** All passed
- **`SitePagesTest` (8 tests — Week 3 Day 2 preserved):** All passed
- **`ExampleTest` (Unit & Feature, 2 tests):** All passed

![PHPUnit Test Suite Results](screenshots/07-phpunit-test-results.png)

---

## 10. Project Structure (Key Day 4 Files)

```text
cynaris-week3-day4/
├── app/
│   ├── Http/Controllers/PostController.php
│   └── Models/
│       ├── Post.php
│       └── Comment.php
├── database/
│   ├── factories/
│   │   ├── PostFactory.php
│   │   └── CommentFactory.php
│   ├── migrations/
│   │   ├── 2026_12_31_000001_create_posts_table.php
│   │   └── 2026_12_31_000002_create_comments_table.php
│   └── seeders/
│       └── PostCommentSeeder.php      # Dedicated Day 4 seeder (existing seeders untouched)
├── resources/views/posts/
│   ├── index.blade.php
│   ├── show.blade.php
│   └── schema.blade.php
├── routes/
│   ├── console.php                    # Adds `demo:queries` Artisan command
│   └── web.php                        # Adds /posts, /posts/schema, /posts/{post}
├── tests/Feature/
│   └── PostCommentDatabaseTest.php
├── screenshots/
│   ├── 01-database-schema.png
│   ├── 02-posts-and-nplusone.png
│   ├── 03-post-detail-comments.png
│   ├── 04-filtered-query.png
│   ├── 05-migrations-and-seeding.png
│   ├── 06-eloquent-query-demo.png
│   └── 07-phpunit-test-results.png
└── README.md
```
