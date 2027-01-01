# Cynaris Journal — Laravel Blog CRUD Application

**Cynaris Full Stack Development Internship — Week 3, Day 5: CRUD Application**

A complete, standalone, responsive **Laravel 13 Blog CRUD Application** built inside `cynaris-week3-day5/` without modifying any previous week's or day's projects. It implements full Create, Read, Update, and Delete workflows using **Eloquent ORM**, **database migrations & idempotent seeding**, dedicated **Form Request validation classes** (`required`, `min`, `max`, `unique`), Blade `@error` directives, **`paginate()` pagination with query-string preservation**, **CSRF protection**, an accessible delete confirmation modal, and **automated PHPUnit feature and unit tests**.

![Cynaris Journal — Blog Posts Index](screenshots/01-blog-index-page1.png)

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Features](#2-features)
3. [Technologies Used](#3-technologies-used)
4. [Project Structure](#4-project-structure)
5. [Database Setup & Schema](#5-database-setup--schema)
6. [Installation & Execution Instructions](#6-installation--execution-instructions)
7. [Application Routes](#7-application-routes)
8. [Validation Rules & CSRF Protection](#8-validation-rules--csrf-protection)
9. [Testing Instructions & Results](#9-testing-instructions--results)
10. [Screenshots](#10-screenshots)

---

## 1. Project Overview

Cynaris Journal is an editorial-style blog platform demonstrating production-aligned Laravel MVC practices:

- Clean RESTful resource routing via `Route::resource('posts', PostController::class)` (plus `/` serving the paginated feed directly).
- Eloquent ORM data persistence using the `Post` model with mass-assignment protection (`$fillable`), attribute casting, model lifecycle hooks (automatic slug and `published_at` management), reusable local query scopes, and computed accessors (`display_excerpt`, `reading_time`, `display_date`).
- Encapsulated validation inside `StorePostRequest` and `UpdatePostRequest` with `Rule::unique()->ignore()` on updates so editing a post without renaming it passes cleanly.
- Server-side Blade validation feedback using `@error`, `old()` input repopulation, `aria-invalid`, and `aria-describedby` attributes.
- Efficient pagination via `Post::query()->paginate(6)->withQueryString()` across 14 seeded posts (3 pages: 6 + 6 + 2).
- Automatic CSRF protection across all mutating routes via Laravel 13's `PreventRequestForgery` middleware, `@csrf` directives, and HTTP method spoofing (`@method('PUT')`, `@method('DELETE')`).

---

## 2. Features

- **Create Blog Posts (`GET /posts/create`, `POST /posts`)** — Dedicated form with title, author, category, optional excerpt, rich body textarea, publication status (`published` / `draft`), live character counters, and CSRF protection.
- **Display All Blog Posts (`GET /`, `GET /posts`)** — Hero overview with live database counts (Total Posts, Published, Drafts, Categories), search bar, category and status filter dropdowns, responsive card grid, and pagination controls.
- **View Individual Posts (`GET /posts/{post}`)** — Full article reader with formatted paragraphs, author avatar, reading time estimate, publication status badge, post ID, generated URL slug, Edit/Delete buttons, Older/Newer post navigation, and Related Posts in the same category.
- **Edit Existing Posts (`GET /posts/{post}/edit`, `PUT/PATCH /posts/{post}`)** — Shared form partial pre-populated with current values, preserving unique-title self-update compatibility via `Rule::unique('posts', 'title')->ignore($postId)`.
- **Delete Posts (`DELETE /posts/{post}`)** — Accessible `<dialog>` confirmation modal (with native `window.confirm` fallback) submitting a CSRF-protected `DELETE` request, followed by a redirect and success flash banner.
- **Search & Filter with Query-String Persistence** — Composable Eloquent scopes (`scopeSearch`, `scopeInCategory`, `scopeWithStatus`) preserve active filters when navigating between paginated pages.
- **Responsive Design & Accessibility** — Adapts smoothly across desktop, tablet, and mobile viewports with a mobile hamburger menu toggle, skip-to-content link, explicit form labels, clear focus rings, and accessible alerts.

---

## 3. Technologies Used

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (`^13.17`) |
| **Language** | PHP 8.3 (`^8.3`) |
| **ORM & Database** | Eloquent ORM with SQLite (default, MySQL-ready) |
| **Templating** | Blade Templates with shared layouts & partials |
| **Validation** | Laravel Form Requests (`StorePostRequest`, `UpdatePostRequest`) |
| **Security** | Laravel CSRF Protection (`PreventRequestForgery` middleware + `@csrf`) |
| **Styling & Interactivity** | Custom responsive CSS3 (Grid, Flexbox, CSS variables) + Vanilla ES6 JS |
| **Testing** | PHPUnit 12 (`^12.5`) with `RefreshDatabase` |
| **Dependency Management** | Composer & npm |

---

## 4. Project Structure

```text
cynaris-week3-day5/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
│   │   │   └── PostController.php          # Full 7-action resource CRUD controller
│   │   └── Requests/
│   │       ├── StorePostRequest.php        # Create validation (required, min, max, unique)
│   │       └── UpdatePostRequest.php       # Update validation with Rule::unique()->ignore()
│   └── Models/
│       └── Post.php                        # Eloquent model, scopes, hooks & accessors
├── database/
│   ├── factories/
│   │   └── PostFactory.php                 # Faker factory for tests & development
│   ├── migrations/
│   │   └── 2027_01_01_000001_create_posts_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php              # Invokes PostSeeder
│       └── PostSeeder.php                  # Idempotent seeder (14 realistic posts)
├── public/
│   ├── css/app.css                         # Responsive editorial stylesheet
│   └── js/app.js                           # Mobile nav, flash dismiss, counters, delete modal
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php                   # Master layout shell
│   ├── partials/
│   │   ├── delete-modal.blade.php          # Accessible confirmation <dialog>
│   │   ├── flash.blade.php                 # Success/error/validation summary banners
│   │   ├── footer.blade.php                # Global footer
│   │   ├── navbar.blade.php                # Sticky responsive navigation bar
│   │   └── pagination.blade.php            # Custom accessible Eloquent pagination view
│   └── posts/
│       ├── _form.blade.php                 # Shared create/edit form with @error directives
│       ├── create.blade.php                # Create view (@csrf)
│       ├── edit.blade.php                  # Edit view (@csrf + @method('PUT'))
│       ├── index.blade.php                 # Paginated blog feed + search/filters
│       └── show.blade.php                  # Individual post reader + delete form
├── routes/
│   └── web.php                             # Home route + Route::resource('posts', ...)
├── screenshots/                            # Captured screenshots of the running app
├── tests/
│   ├── Feature/
│   │   └── BlogCrudTest.php                # End-to-end CRUD, validation, pagination & CSRF tests
│   └── Unit/
│       └── PostModelTest.php               # Slug generation, excerpt & reading time unit tests
├── .env.example
├── composer.json
├── phpunit.xml
└── README.md
```

---

## 5. Database Setup & Schema

The application uses **SQLite** by default so it runs locally without requiring an external database server. You can also switch to MySQL by updating `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.

### `posts` Table Schema

| Column | Type | Nullable | Constraints / Notes |
| :--- | :--- | :--- | :--- |
| `id` | `bigint unsigned` | NO | Primary Key, Auto Increment |
| `title` | `varchar(150)` | NO | `UNIQUE` index |
| `slug` | `varchar(180)` | NO | `UNIQUE` index (auto-generated from `title`) |
| `author` | `varchar(100)` | NO | Author display name |
| `category` | `varchar(60)` | NO | Indexed (`Laravel`, `PHP`, `Databases`, `Frontend`, `Testing`, `DevOps`) |
| `excerpt` | `varchar(255)` | YES | Optional summary (auto-truncated from `body` if omitted) |
| `body` | `text` | NO | Full blog article content |
| `status` | `varchar(20)` | NO | Indexed, default `'published'` (`published` / `draft`) |
| `published_at` | `timestamp` | YES | Indexed, automatically set when published / cleared for drafts |
| `created_at` | `timestamp` | YES | Managed by `$table->timestamps()` |
| `updated_at` | `timestamp` | YES | Managed by `$table->timestamps()` |

### Seeding

`PostSeeder` uses `Post::query()->updateOrCreate(['slug' => $slug], ...)` to seed **14 sample posts** (12 published + 2 drafts across 6 categories) **idempotently**, spanning **3 paginated pages** (`6 + 6 + 2`). Running `php artisan db:seed` multiple times will never cause duplicate-key errors.

---

## 6. Installation & Execution Instructions

### Prerequisites

- PHP `>= 8.3` with extensions: `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `curl`
- Composer `>= 2.x`

### Quick Start

```bash
# 1. Navigate into the Day 5 project folder
cd cynaris-week3-day5

# 2. Install PHP dependencies (if vendor/ is not already present)
composer install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Create the SQLite database file (PowerShell: New-Item database/database.sqlite)
touch database/database.sqlite

# 5. Run migrations and seed 14 sample posts
php artisan migrate --seed

# 6. Start the local Laravel development server
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

---

## 7. Application Routes

| HTTP Method | URI | Route Name | Controller Action | Purpose |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `PostController@index` | Paginated blog home page |
| `GET` | `/posts` | `posts.index` | `PostController@index` | List posts with search, category, status filters & pagination |
| `GET` | `/posts/create` | `posts.create` | `PostController@create` | Display create post form |
| `POST` | `/posts` | `posts.store` | `PostController@store` | Validate (`StorePostRequest`) and persist new post |
| `GET` | `/posts/{post}` | `posts.show` | `PostController@show` | View individual post with adjacent & related links |
| `GET` | `/posts/{post}/edit` | `posts.edit` | `PostController@edit` | Display edit post form |
| `PUT/PATCH` | `/posts/{post}` | `posts.update` | `PostController@update` | Validate (`UpdatePostRequest`) and update post |
| `DELETE` | `/posts/{post}` | `posts.destroy` | `PostController@destroy` | Delete post from database |
| `GET` | `/up` | — | Framework Health Check | Application health endpoint |

Verify registered routes anytime with:

```bash
php artisan route:list
```

---

## 8. Validation Rules & CSRF Protection

### Form Request Rules (`StorePostRequest` / `UpdatePostRequest`)

| Field | Rules | Notes |
| :--- | :--- | :--- |
| `title` | `required`, `string`, `min:5`, `max:150`, `unique:posts,title` | Ignores current post ID on update |
| `slug` | `required`, `string`, `max:180`, `unique:posts,slug` | Auto-generated in `prepareForValidation()`; ignores current ID on update |
| `author` | `required`, `string`, `min:2`, `max:100` | Trimmed before validation |
| `category` | `required`, `string`, `min:2`, `max:60`, `Rule::in(Post::CATEGORIES)` | Restricts to valid topics |
| `excerpt` | `nullable`, `string`, `min:10`, `max:255` | Optional; validated only when provided |
| `body` | `required`, `string`, `min:20`, `max:10000` | Supports multi-paragraph content |
| `status` | `required`, `Rule::in(['published', 'draft'])` | Controls `published_at` timestamp |

Forms use `novalidate` so Laravel's server-side validation messages render consistently inside Blade via `@error('field')` while keeping `old()` input populated.

### CSRF Protection

- All routes in `routes/web.php` run inside Laravel 13's `web` middleware group, which includes `Illuminate\Foundation\Http\Middleware\PreventRequestForgery`.
- Every mutating form (`create`, `edit`, and `delete`) includes `@csrf`.
- Update and delete forms spoof HTTP verbs with `@method('PUT')` and `@method('DELETE')`.
- Submitting `POST /posts` without a valid `_token` was verified live to return **HTTP 419 Page Expired**.

---

## 9. Testing Instructions & Results

Run the automated PHPUnit test suite against an isolated in-memory SQLite database (`:memory:` configured in `phpunit.xml`):

```bash
php artisan test
```

### Verified Test Summary

- **Tests:** `19 passed` (`0 failed`)
- **Assertions:** `115`
- **Coverage:**
  - Home and index rendering + empty state
  - Create form CSRF token presence & storing published and draft posts
  - Individual post rendering + 404 handling for missing posts
  - Edit form rendering, update persistence, and self-title uniqueness exception (`Rule::unique()->ignore()`)
  - Delete operation & database removal verification
  - `required`, `min`, `max`, `unique` (title & slug), and enum validation rules
  - Blade `@error` rendering and `old()` input preservation after failed validation
  - Idempotent seeding (14 posts across 2 consecutive runs)
  - Pagination splitting 14 records across 3 pages (`6 + 6 + 2`)
  - Search, category, and status filtering with `withQueryString()` preservation
  - CSRF middleware registration on the `web` group and `posts.store` route
  - Live HTTP verification: all GET routes returned `200 OK`, unauthenticated `POST /posts` without `_token` returned `419 Page Expired`, and invalid POST with valid CSRF token rendered real `@error` messages.

---

## 10. Screenshots

### All Blog Posts (Page 1 of 3)
![Blog Index Page 1](screenshots/01-blog-index-page1.png)

### Eloquent Pagination (Page 2 of 3)
![Blog Index Page 2](screenshots/02-blog-index-page2.png)

### Create New Post Form (with `@csrf` & Character Counters)
![Create New Post Form](screenshots/03-post-create-form.png)

### Individual Post Reader View
![Post Detail View](screenshots/04-post-detail-view.png)

### Edit Existing Post Form (`@method('PUT')`)
![Edit Post Form](screenshots/05-post-edit-form.png)

### Form Request Validation Errors (`@error` Directives & Preserved Input)
![Validation Errors](screenshots/06-validation-errors.png)

### Responsive Mobile Layout
![Mobile Responsive View](screenshots/07-mobile-responsive.png)

---

**Author:** Jerusha Pamella Felix  
**Repository:** [cynaris-internship-jerusha](https://github.com/jerupam06-byte/cynaris-internship-jerusha)  
**Branch:** `feature/week-3-day-5`
