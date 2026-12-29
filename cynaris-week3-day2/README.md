# Cynaris Laravel Portal

**Cynaris Full Stack Development Internship — Week 3, Day 2: Laravel Basics**

A responsive Laravel demonstration website showcasing named GET/POST routing, MVC controllers, `compact()` data binding, reusable Blade templating (`@extends`, `@section`, `@yield`, `@include`), CSRF-protected form validation, and safe environment configuration.

## Objectives Completed

- Created a standalone Laravel project inside `cynaris-week3-day2/` without modifying previous assignments.
- Registered **7 named web routes** (`5 GET`, `2 POST`) in `routes/web.php`.
- Built **2 controllers**:
  - `HomeController` (`index`, `about`, `dashboard`)
  - `ContactController` (`show`, `submit`, `submissions`, `clear`)
- Implemented reusable Blade templates using `@extends`, `@section`, `@yield`, and `@include`.
- Passed all controller data to Blade views using PHP's `compact()`.
- Configured local `.env` safely (file session/cache drivers, `APP_KEY` generated locally, excluded from Git).
- Designed a cohesive, mobile-responsive UI with Home, About, Dashboard, Contact, and Submissions pages.

## Project Structure

```text
cynaris-week3-day2/
├── app/Http/Controllers/
│   ├── HomeController.php        # Home, About, and Dashboard actions
│   └── ContactController.php     # Contact form, validation, submissions log, clear action
├── routes/
│   └── web.php                   # 7 named GET/POST routes
├── resources/views/
│   ├── layouts/app.blade.php     # Master layout (@yield + @include)
│   ├── partials/
│   │   ├── navbar.blade.php      # Reusable responsive navigation bar
│   │   ├── flash.blade.php       # Reusable flash & validation alerts
│   │   ├── stat-card.blade.php   # Reusable KPI metric card
│   │   └── footer.blade.php      # Reusable footer
│   └── pages/
│       ├── home.blade.php        # Home page (@extends + @section + @include)
│       ├── about.blade.php       # About page & MVC overview
│       ├── dashboard.blade.php   # Dashboard (routes, Blade checklist, env summary, inquiries)
│       ├── contact.blade.php     # Working CSRF-protected contact form
│       └── submissions.blade.php # Session-stored inquiries log
├── public/
│   ├── css/app.css               # Responsive stylesheet (no build step required)
│   └── js/app.js                 # Mobile menu, alert dismiss & live character counter
├── tests/Feature/
│   └── SitePagesTest.php         # Automated feature tests
└── .env.example                  # Safe environment template (no secrets)
```

## Registered Routes

| Method | URI | Name | Controller Action | Purpose |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `HomeController@index` | Home page |
| `GET` | `/about` | `about` | `HomeController@about` | About & MVC architecture |
| `GET` | `/dashboard` | `dashboard` | `HomeController@dashboard` | Routes, Blade checklist, safe env summary |
| `GET` | `/contact` | `contact` | `ContactController@show` | Contact page & form |
| `POST` | `/contact` | `contact.submit` | `ContactController@submit` | Validate & store inquiry in session |
| `GET` | `/contact/submissions` | `contact.submissions` | `ContactController@submissions` | View submitted session inquiries |
| `POST` | `/contact/submissions/clear` | `contact.clear` | `ContactController@clear` | Clear session inquiries |

## Blade Directives Demonstrated

- `@extends('layouts.app')` — used across all 5 page views
- `@section` / `@endsection` — defines `title`, `meta_description`, `content`
- `@yield` — master layout defines `title`, `meta_description`, `styles`, `content`, `scripts`
- `@include` — reuses `navbar`, `flash`, `stat-card`, and `footer` partials
- `@csrf`, `@error`, `@selected`, `old()`, `@foreach`, `@forelse`

## How to Run Locally

```bash
cd cynaris-week3-day2
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Then open `http://localhost:8000` in your browser.

> **Note:** Local `.env` uses `SESSION_DRIVER=file`, `CACHE_STORE=file`, and `QUEUE_CONNECTION=sync` so the application runs immediately without requiring SQLite/MySQL extensions to be enabled in `php.ini`.

## Running Tests

```bash
php artisan test
```
