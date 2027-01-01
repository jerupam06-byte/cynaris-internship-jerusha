<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Seed 14 sample blog posts idempotently so pagination spans 3 pages (6 + 6 + 2).
     */
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Mastering Laravel CRUD Workflows with Resource Controllers',
                'author' => 'Jerusha Pamella Felix',
                'category' => 'Laravel',
                'status' => 'published',
                'days_ago' => 1,
                'excerpt' => 'A practical walkthrough of Laravel resource routing, route model binding, and clean controller actions for maintainable web apps.',
                'body' => "Resource controllers keep CRUD endpoints predictable and easy to navigate. With a single Route::resource() declaration, Laravel registers all seven RESTful routes covering listing, creation, persistence, detail inspection, editing, updating, and deletion.\n\nCombining resource controllers with implicit route model binding removes boilerplate findOrFail() calls. Laravel resolves the incoming route parameter into an Eloquent Post instance and returns a clean 404 page automatically when a record does not exist.\n\nAlways pair state-changing actions with the Post/Redirect/Get pattern. Redirecting with a session flash message prevents accidental duplicate submissions when a user refreshes the browser and provides immediate visual confirmation of every action.",
            ],
            [
                'title' => 'Form Request Validation Patterns for Clean Controllers',
                'author' => 'Arun Kumar',
                'category' => 'Laravel',
                'status' => 'published',
                'days_ago' => 2,
                'excerpt' => 'Move validation rules, normalization, and custom error messages out of controllers into dedicated Form Request classes.',
                'body' => "Keeping validation logic inside controller methods quickly makes them bloated and difficult to test. Laravel Form Request classes encapsulate authorization, input normalization, validation rules, custom messages, and friendly attribute names in one focused class.\n\nWhen creating a post, unique rules ensure duplicate titles cannot slip into the database. During updates, Rule::unique('posts', 'title')->ignore(\$postId) lets users save edits to the same record without tripping a false collision against itself.\n\nInside Blade templates, combining the @error directive with old() helper calls creates a forgiving user experience: every invalid field highlights clearly while valid user input stays intact.",
            ],
            [
                'title' => 'Understanding Eloquent Pagination Without Performance Surprises',
                'author' => 'Meera Krishnan',
                'category' => 'Databases',
                'status' => 'published',
                'days_ago' => 3,
                'excerpt' => 'Use paginate() and withQueryString() to serve large collections efficiently while preserving search and filter parameters.',
                'body' => "Loading every row from a growing table with Model::all() wastes memory and slows page rendering. Eloquent's paginate() method executes only a COUNT query and a bounded LIMIT/OFFSET query, returning a LengthAwarePaginator ready for Blade views.\n\nWhen your index page supports search queries or category filters, chaining withQueryString() preserves active query parameters across every pagination link so users never lose their filtered context when navigating to page two or three.\n\nCustom pagination views let you match the exact design system of your application while remaining accessible with aria-label and aria-current attributes.",
            ],
            [
                'title' => 'Protecting Web Forms with Laravel CSRF Middleware',
                'author' => 'Jerusha Pamella Felix',
                'category' => 'Laravel',
                'status' => 'published',
                'days_ago' => 4,
                'excerpt' => 'How cross-site request forgery tokens safeguard POST, PUT, PATCH, and DELETE routes across your Laravel application.',
                'body' => "Cross-Site Request Forgery (CSRF) attacks trick an authenticated browser into submitting unwanted requests to a trusted site. Laravel mitigates this threat automatically for every web route that mutates state by validating a per-session token.\n\nAdding the @csrf directive inside every HTML form inserts a hidden _token input that matches the server-side session token. Requests arriving without a valid token are rejected with HTTP 419 Page Expired before the controller executes.\n\nBecause HTML forms only support GET and POST natively, Laravel pairs @csrf with @method('PUT') and @method('DELETE') spoofing fields to route updates and deletions cleanly through RESTful endpoints.",
            ],
            [
                'title' => 'Designing Responsive Editorial Layouts with Modern CSS',
                'author' => 'Divya Nair',
                'category' => 'Frontend',
                'status' => 'published',
                'days_ago' => 6,
                'excerpt' => 'Build clean reading experiences that adapt effortlessly from desktop monitors to tablets and compact mobile screens.',
                'body' => "A great blog puts readability first. Generous line height, a comfortable measure around 65 to 75 characters per line, strong contrast between text and surface, and deliberate spacing around headings make long-form articles effortless to scan.\n\nCSS Grid with auto-responsive breakpoints lets post cards reflow gracefully from three columns on widescreen displays to two columns on tablets and a single crisp column on phones.\n\nUsing CSS custom properties for colors, radii, spacing, and shadows keeps the stylesheet cohesive and dramatically simplifies future theme refinements.",
            ],
            [
                'title' => 'Writing Reliable Feature Tests with RefreshDatabase in PHPUnit',
                'author' => 'Rohan Deshmukh',
                'category' => 'Testing',
                'status' => 'published',
                'days_ago' => 8,
                'excerpt' => 'Verify routes, validation rules, database persistence, pagination, and redirects automatically against an isolated SQLite database.',
                'body' => "Automated feature tests give you the confidence to refactor controllers, views, and queries without fear of breaking critical user flows. Laravel's RefreshDatabase trait wraps each test in a clean database state so tests never leak side effects into one another.\n\nStrong CRUD test suites cover the happy path as well as boundary cases: empty required fields, strings shorter than min length, strings exceeding max length, duplicate unique titles, and self-update uniqueness exceptions.\n\nTesting pagination across multiple pages confirms that every record appears on the expected page and that query filters remain intact across links.",
            ],
            [
                'title' => 'Modern PHP 8.3 Features Every Backend Developer Should Use',
                'author' => 'Karthik Subramanian',
                'category' => 'PHP',
                'status' => 'published',
                'days_ago' => 10,
                'excerpt' => 'Typed class constants, readonly properties, match expressions, and named arguments make everyday PHP code clearer and safer.',
                'body' => "Modern PHP looks remarkably different from legacy procedural scripts. Strict return types, union types, constructor property promotion, and typed class constants catch mismatches early and communicate intent directly in method signatures.\n\nThe match expression replaces verbose switch blocks with strict comparisons and exhaustive value mapping. Combined with arrow functions and nullsafe operators, collection pipelines become concise without losing readability.\n\nAdopting these conventions in Laravel models, requests, and controllers yields codebases that are easier for teams to review and maintain.",
            ],
            [
                'title' => 'Database Migrations and Seeders for Reproducible Environments',
                'author' => 'Ananya Sharma',
                'category' => 'Databases',
                'status' => 'published',
                'days_ago' => 12,
                'excerpt' => 'Version-control your schema changes and write idempotent seeders so every developer starts with identical sample data.',
                'body' => "Migrations act as version control for your relational schema. Anyone cloning a repository can run php artisan migrate to recreate tables, column types, lengths, indexes, and unique constraints identically across SQLite, MySQL, or PostgreSQL.\n\nSeeders complement migrations by populating meaningful development data. Writing seeders with updateOrCreate() ensures they are idempotent: executing php artisan db:seed repeatedly updates existing records rather than throwing duplicate key errors.\n\nPairing seeders with model factories gives both developers and automated test suites realistic fixtures on demand.",
            ],
            [
                'title' => 'Query Scopes in Eloquent for Expressive Filtering',
                'author' => 'Jerusha Pamella Felix',
                'category' => 'Databases',
                'status' => 'published',
                'days_ago' => 15,
                'excerpt' => 'Encapsulate reusable search, category, and status filters directly on your Eloquent models as composable query scopes.',
                'body' => "Repeating where() clauses across controllers introduces drift and clutter. Local Eloquent scopes like scopeSearch(), scopeInCategory(), and scopeWithStatus() wrap filtering rules into chainable, self-documenting methods.\n\nBecause each scope safely exits early when its parameter is empty, controllers can chain them unconditionally: Post::query()->search(\$q)->inCategory(\$category)->withStatus(\$status)->paginate(6).\n\nThat single readable pipeline supports full-text-style keyword matching, facet filtering, sorting, and pagination cleanly in one query.",
            ],
            [
                'title' => 'Accessible Form Errors and Keyboard-Friendly Navigation',
                'author' => 'Divya Nair',
                'category' => 'Frontend',
                'status' => 'published',
                'days_ago' => 18,
                'excerpt' => 'Improve form usability with semantic labels, aria-invalid attributes, clear focus rings, and readable error messages.',
                'body' => "Accessibility is not an afterthought — it makes web applications clearer and faster for everyone. Every input field should pair with an explicit label element connected through matching for and id attributes.\n\nWhen server-side validation fails, set aria-invalid='true' and link the field to its @error message container with aria-describedby so screen readers announce the exact mistake immediately.\n\nVisible keyboard focus outlines, semantic button elements, and a clear confirmation dialog for destructive deletes prevent accidental data loss across desktop and touch devices.",
            ],
            [
                'title' => 'Structuring Clean Blade Layouts with Partials and Components',
                'author' => 'Meera Krishnan',
                'category' => 'Frontend',
                'status' => 'published',
                'days_ago' => 21,
                'excerpt' => 'Eliminate duplicated markup by extracting shared navigation bars, flash banners, pagination controls, and CRUD forms.',
                'body' => "Blade template inheritance keeps multi-page applications consistent. A single layouts/app.blade.php shell holds document metadata, header navigation, flash messages, main content yield slots, and the footer.\n\nExtracting a shared posts/_form.blade.php partial for both create and edit screens guarantees identical validation rules, field hints, accessibility markup, and styling across both workflows.\n\nSmall focused partials make visual refinements effortless because updating one file propagates consistently across every page.",
            ],
            [
                'title' => 'Effective Debugging Techniques in Laravel Local Development',
                'author' => 'Rohan Deshmukh',
                'category' => 'Testing',
                'status' => 'published',
                'days_ago' => 24,
                'excerpt' => 'Trace routes, SQL queries, validation bags, and request payloads quickly using Artisan inspection commands and logs.',
                'body' => "Before reaching for guesswork when a route misbehaves, run php artisan route:list to confirm the HTTP verb, URI pattern, route name, and controller action registered by Laravel.\n\nFor database issues, inspect storage/logs/laravel.log and verify schema columns with php artisan migrate:status. Keeping APP_DEBUG enabled only in local environments reveals full stack traces without leaking sensitive details in production.\n\nPairing quick CLI checks with targeted PHPUnit assertions turns bug hunting into a predictable, repeatable habit.",
            ],
            [
                'title' => 'Zero-Downtime Deployment Checklist for PHP and Laravel Apps',
                'author' => 'Karthik Subramanian',
                'category' => 'DevOps',
                'status' => 'draft',
                'days_ago' => 27,
                'excerpt' => 'A working draft covering config caching, forward-compatible migrations, health endpoints, and environment checks before release.',
                'body' => "Deploying Laravel applications smoothly starts with repeatable automation. Before switching traffic, verify environment secrets, confirm PHP extensions match composer.json requirements, and ensure database backups are current.\n\nAlways run forward-compatible migrations that avoid dropping columns still referenced by running workers. Cache configuration, routes, and compiled Blade views during release builds to reduce per-request overhead.\n\nFinally, monitor the built-in /up health route and inspect application logs immediately after rollout to catch configuration mismatches within seconds.",
            ],
            [
                'title' => 'Upcoming Notes: Adding Full-Text Search and Post Revisions',
                'author' => 'Ananya Sharma',
                'category' => 'DevOps',
                'status' => 'draft',
                'days_ago' => 30,
                'excerpt' => 'Exploratory roadmap notes for evolving a single-table Blog CRUD app into a multi-author publishing workflow.',
                'body' => "Once core CRUD operations, validation, pagination, and tests are solid, a blog application offers rich opportunities for incremental architecture improvements.\n\nFuture iterations can introduce revision history snapshots before updates, authentication guards restricting edits to post owners, image cover uploads via Laravel Storage, and scheduled publishing queues.\n\nKeeping each enhancement behind passing feature tests ensures new capabilities strengthen the foundation without introducing regressions.",
            ],
        ];

        foreach ($posts as $data) {
            $slug = Str::slug($data['title']);
            $publishedAt = $data['status'] === 'published'
                ? Carbon::now()->subDays($data['days_ago'])->setTime(10, 30)
                : null;

            Post::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'author' => $data['author'],
                    'category' => $data['category'],
                    'excerpt' => $data['excerpt'],
                    'body' => $data['body'],
                    'status' => $data['status'],
                    'published_at' => $publishedAt,
                ],
            );
        }
    }
}
