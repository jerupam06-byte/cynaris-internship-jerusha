# PHP Form Handling and Validation System

**Cynaris Full Stack Development Internship — Week 3, Day 1: PHP Fundamentals**

A beginner-friendly PHP mini-project demonstrating core PHP programming concepts, superglobals (`$_GET`, `$_POST`, `$_SESSION`), server-side form validation, and XSS-safe HTML rendering using native HTML5, CSS3, and PHP.

## Objective

Build a clean, secure, and responsive user registration web application without frameworks while practicing fundamental PHP syntax, request handling, session management, and input/output security.

## Technologies Used

- **PHP** (compatible with PHP 7.4+ / tested on PHP 8.2.0)
- **HTML5** (semantic markup and accessible form controls)
- **CSS3** (custom properties, Flexbox, CSS Grid, responsive media queries)

## Project Folder Structure

```text
php_basics/
├── index.php          # Main UI: session banner, registration form, superglobals & PHP fundamentals showcase
├── form_handler.php   # Handles POST submissions, validation, session updates, and PRG redirects
├── validation.php     # Reusable sanitization, validation, escaping, and helper functions
├── style.css          # Responsive, accessible styling with a consistent colour palette
└── README.md          # Project documentation and setup instructions
```

## PHP Concepts Demonstrated

- **Variables & Data Types**: `string`, `int`, `float`, `bool`, `array`, and `null`, inspected using `gettype()`.
- **Arrays**: Indexed (`$coreTopics`), associative (`$internProfile`), and multidimensional (`$learningModules`) arrays.
- **Loops**:
  - `for` loop generating a 5-day Week 3 sprint tracker.
  - `foreach` loop rendering tables, badges, lists, and form options.
  - `while` loop generating readiness progress checkpoints.
- **Conditions (`if` / `elseif` / `else`)**: Classifying age groups, learning progress levels, flash alerts, and validation outcomes.
- **User-Defined Functions**: `startSecureSession()`, `escapeOutput()`, `cleanInput()`, `normalizeWhitespace()`, `stringLength()`, `getAgeGroup()`, `calculateProgressLevel()`, `formatProfileSummary()`, and `validateRegistrationForm()`.
- **Superglobals**:
  - `$_GET`: Reads optional `topic` (to highlight a PHP concept card) and `learner` (escaped greeting banner) query parameters.
  - `$_POST`: Submits and processes all 6 registration form fields via `form_handler.php`.
  - `$_SESSION`: Tracks visit count, valid submission count, flash messages, sticky form input, and validated result data across redirects.

## Registration Form Fields

- Full Name (required, 2–100 characters, letters/spaces/`.`/`'`/`-`)
- Email Address (required, sanitized and validated via PHP filter functions)
- Phone Number (required, 10–15 digits; optional leading `+`, spaces, hyphens, parentheses)
- Age (required, whole number between 13 and 120 via `FILTER_VALIDATE_INT`)
- Gender (required, validated against a strict server-side whitelist)
- City (required, 2–80 characters, letters/spaces/`.`/`,`/`'`/`-`)

## Security Measures Implemented

- **Authoritative Server-Side Validation**: Every field is validated in `validation.php` even if browser HTML5 constraints are bypassed.
- **Input Trimming & Sanitisation**: `cleanInput()` verifies input types, strips null bytes and ASCII control characters, and trims whitespace. (Deprecated `FILTER_SANITIZE_STRING` is intentionally avoided.)
- **PHP Filter Functions**: Uses `FILTER_SANITIZE_EMAIL`, `FILTER_VALIDATE_EMAIL`, and `FILTER_VALIDATE_INT` with explicit `min_range` / `max_range` options.
- **Whitelist Validation**: Gender options and `$_GET['topic']` values are strictly checked against predefined constant arrays.
- **XSS Prevention**: All dynamic output—including `$_POST` results, sticky form values, `$_GET` parameters, and `$_SESSION` messages—is escaped with `htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`.
- **Safe Session Handling**: Configures `HttpOnly` and `SameSite=Lax` cookie attributes (and `Secure` when served over HTTPS) and calls `session_regenerate_id(true)` after successful registration.
- **Post/Redirect/Get (PRG) Pattern**: Prevents accidental duplicate form submissions when refreshing the browser.

## How to Run Locally

### Option 1: PHP Built-in Development Server (Recommended)

From the repository root (`cynaris-internship-jerusha`):

```bash
php -S localhost:8000 -t php_basics
```

Then open `http://localhost:8000` in your browser.

> **Windows / WAMP note:** If `php` is not on your system `PATH`, run it using your WAMP PHP executable path (for example):
> ```powershell
> C:\wamp64\bin\php\php8.2.0\php.exe -S localhost:8000 -t php_basics
> ```

### Option 2: XAMPP / WAMP

1. Copy the `php_basics` folder into your web server root:
   - **XAMPP**: `C:\xampp\htdocs\php_basics`
   - **WAMP**: `C:\wamp64\www\php_basics`
2. Start **Apache** from the XAMPP or WAMP Control Panel.
3. Open `http://localhost/php_basics/` in your browser.

## Testing Scenarios

1. Submit a completely valid registration form and confirm the result card appears with escaped data and age category.
2. Submit with empty fields (bypassing HTML5 `required`) and confirm server-side error messages appear.
3. Enter an invalid email address and confirm `FILTER_VALIDATE_EMAIL` catches it.
4. Enter an invalid age (e.g., `10` or `abc`) and invalid phone number (e.g., `12345`) and confirm validation errors appear.
5. Enter HTML tags/special characters (e.g., `<script>alert('XSS')</script>`) in form fields and `$_GET` parameters to verify safe escaping without script execution.
6. Refresh and navigate between requests to verify `$_SESSION` messages and counters persist.
7. Visit `?topic=loops` and `?learner=Jerusha` to verify `$_GET` query parameter handling.
