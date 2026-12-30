# Cynaris Product Manager — MVC Architecture

**Cynaris Full Stack Development Internship — Week 3, Day 3: MVC Architecture**

A working Laravel Product Management CRUD application that demonstrates Model-View-Controller (MVC) separation of concerns, Eloquent relationships, resource routing, route model binding, server-side validation, and responsive Blade templates.

![Laravel MVC Request Lifecycle](mvc-architecture.png)

---

## 1. Introduction to MVC

**MVC (Model-View-Controller)** is a software architectural pattern that separates an application into three distinct layers:

- **Model** — Manages data, database queries, and relationships.
- **View** — Renders the user interface (HTML/Blade templates).
- **Controller** — Handles incoming HTTP requests, validates input, coordinates models, and returns responses.

Separating these layers makes applications easier to read, test, debug, and maintain as they grow.

---

## 2. What is a Model?

A **Model** represents a database table and its business rules using Laravel's **Eloquent ORM**.

In this project:

- `app/Models/Product.php` maps to the `products` table:
  - `$fillable` mass-assignment attributes: `category_id`, `name`, `description`, `price`, `category`.
  - Attribute `casts()` for `price` (`decimal:2`) and timestamps.
  - `belongsTo(Category::class, 'category_id')` relationship (`categoryRecord()` — named to avoid shadowing the `category` string column).
  - Query scope `scopeFilter()` for search and category filtering.
  - Accessor `getFormattedPriceAttribute()` for displaying currency cleanly (`₹1,499.00`).
- `app/Models/Category.php` maps to the `categories` table and defines `hasMany(Product::class)`.

---

## 3. What is a View?

A **View** is responsible only for presenting data to the user. Laravel uses the **Blade** templating engine (`*.blade.php`).

- Escapes output automatically with `{{ $value }}` to protect against XSS.
- Reuses a shared layout (`layouts/app.blade.php`) and partials (`navbar`, `flash`, `stat-card`, `footer`).
- Uses a shared `_form.blade.php` partial between `create` and `edit` views to avoid duplication.

---

## 4. What is a Controller?

A **Controller** sits between routes, models, and views. It receives the HTTP request, validates input, interacts with Eloquent models, handles errors, and returns a view or redirect response.

`app/Http/Controllers/ProductController.php` implements all **7 standard resource actions**:

| Method | Responsibility |
| :--- | :--- |
| `index()` | Fetches paginated products (with optional search/category filter), summary metrics, and renders `products.index`. |
| `create()` | Loads categories and displays the product creation form (`products.create`). |
| `store()` | Validates input, links/creates the `Category`, saves the `Product`, handles exceptions, and redirects with flash message. |
| `show(Product $product)` | Uses route model binding to load a single product and its category, rendering `products.show`. |
| `edit(Product $product)` | Uses route model binding to populate the edit form (`products.edit`). |
| `update(Request $request, Product $product)` | Validates input, updates the bound `Product`, handles exceptions, and redirects with flash message. |
| `destroy(Product $product)` | Deletes the bound `Product` inside a `try/catch` block and redirects to `products.index`. |

---

## 5. Laravel Request Lifecycle

See [`mvc-architecture.png`](mvc-architecture.png) for the full diagram:

1. **Browser** sends an **HTTP Request** (e.g., `GET /products/1` or `POST /products`).
2. **Laravel Routes** (`routes/web.php`) matches the URI and HTTP verb to a controller action.
3. **Controller** (`ProductController`) validates input and applies application logic.
4. **Model** (`Product` / `Category`) queries or updates the **Database** via Eloquent ORM.
5. **Model returns data** as hydrated Eloquent objects back to the **Controller**.
6. **Controller** passes data using `compact()` into a **Blade View**.
7. **Blade View** compiles into HTML and returns an **HTTP Response** (`200 OK` or `302 Redirect`).
8. **Browser** renders the updated interface and any flash/validation messages.

---

## 6. Route Model Binding

Instead of manually running `Product::findOrFail($id)` inside every controller method, Laravel automatically resolves route parameters whose name and type hint match an Eloquent model:

```php
public function show(Product $product): View
{
    $product->load('categoryRecord');
    return view('products.show', compact('product'));
}
```

When a user visits `/products/1`, Laravel queries `products` where `id = 1` and injects the matching `Product` instance. If no record exists (e.g., `/products/99999`), Laravel automatically returns a **404 Not Found** response.

---

## 7. Resource Controller vs Regular Controller

| Feature | Resource Controller | Regular Controller |
| :--- | :--- | :--- |
| **Route Registration** | Single line: `Route::resource('products', ProductController::class);` | One route definition per method (`Route::get(...)`, `Route::post(...)`). |
| **Methods** | Follows Laravel's 7 standard CRUD actions (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`). | Custom method names tailored to specific pages or workflows. |
| **Named Routes** | Auto-generated (`products.index`, `products.show`, etc.). | Manually named with `->name(...)`. |
| **Best For** | Standard RESTful CRUD resources (Products, Posts, Users). | Custom pages (Home, About, Contact, Dashboard). |

---

## 8. CRUD Operations (Resource Routes)

All 7 routes registered by `Route::resource('products', ProductController::class)`:

| CRUD | HTTP Method | URI | Route Name | Controller Action |
| :--- | :--- | :--- | :--- | :--- |
| **Read (List)** | `GET` | `/products` | `products.index` | `ProductController@index` |
| **Create (Form)** | `GET` | `/products/create` | `products.create` | `ProductController@create` |
| **Create (Save)** | `POST` | `/products` | `products.store` | `ProductController@store` |
| **Read (Single)** | `GET` | `/products/{product}` | `products.show` | `ProductController@show` |
| **Update (Form)** | `GET` | `/products/{product}/edit` | `products.edit` | `ProductController@edit` |
| **Update (Save)** | `PUT`/`PATCH` | `/products/{product}` | `products.update` | `ProductController@update` |
| **Delete** | `DELETE` | `/products/{product}` | `products.destroy` | `ProductController@destroy` |

---

## 9. Project Structure

```text
cynaris-week3-day3/
├── app/
│   ├── Http/Controllers/
│   │   ├── ProductController.php      # All 7 MVC CRUD methods + validation & error handling
│   │   ├── HomeController.php         # Preserved from Week 3 Day 2
│   │   └── ContactController.php      # Preserved from Week 3 Day 2
│   └── Models/
│       ├── Product.php                # Eloquent model ($fillable, casts, categoryRecord, scopeFilter)
│       └── Category.php               # Eloquent model (hasMany products)
├── database/
│   ├── factories/ProductFactory.php   # Factory for automated tests
│   ├── migrations/
│   │   ├── 2026_12_30_000001_create_categories_table.php
│   │   └── 2026_12_30_000002_create_products_table.php
│   └── seeders/
│       ├── ProductSeeder.php          # Seeds 5 categories & 8 sample products
│       └── DatabaseSeeder.php
├── resources/views/
│   ├── layouts/app.blade.php          # Shared master layout
│   ├── partials/                      # Reusable navbar, flash, stat-card, footer
│   └── products/
│       ├── _form.blade.php            # Shared form inputs partial
│       ├── index.blade.php            # Product list, KPI stats, search/filter, pagination
│       ├── show.blade.php             # Single product detail & route model binding note
│       ├── create.blade.php           # Create product form (@csrf)
│       └── edit.blade.php             # Edit product form (@csrf + @method('PUT'))
├── routes/web.php                     # Route::resource('products', ...) + Day 2 routes
├── public/css/app.css                 # Responsive stylesheet (no build step required)
├── public/js/app.js                   # Mobile menu, alert dismiss & character counter
├── tests/Feature/
│   ├── ProductCrudTest.php            # Automated CRUD, validation, binding & XSS tests
│   └── SitePagesTest.php              # Preserved Week 3 Day 2 feature tests
├── mvc-architecture.png               # MVC request lifecycle diagram
└── README.md                          # Assignment documentation
```

---

## 10. How to Run the Application

### Standard Setup

```bash
cd cynaris-week3-day3
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Then open `http://localhost:8000/products` in your browser.

### Environment Note (`pdo_sqlite` on this Machine)

In the local PHP 8.3.38 installation (`C:\Users\jerus\Downloads\php-8.3.38-Win32-vs16-x64\php.ini`), `pdo_mysql` is enabled while `pdo_sqlite` and `sqlite3` DLLs exist inside `ext/` but are not enabled in `php.ini`.

To run migrations, seeders, the dev server, or tests **without editing `php.ini`**, pass the extension flags directly:

```powershell
# Migrate and seed SQLite database
php -d extension=pdo_sqlite -d extension=sqlite3 artisan migrate --seed

# Run automated PHPUnit tests (direct runner keeps -d flags for the test process)
php -d extension=pdo_sqlite -d extension=sqlite3 vendor/bin/phpunit --testdox

# Start the local development server
php -d extension=pdo_sqlite -d extension=sqlite3 artisan serve
```

Alternatively, uncomment `extension=pdo_sqlite` and `extension=sqlite3` in your `php.ini`, or start WAMP's MySQL/MariaDB service (`wampmysqld64` / `wampmariadb64`) and update `DB_*` settings in `.env`.
