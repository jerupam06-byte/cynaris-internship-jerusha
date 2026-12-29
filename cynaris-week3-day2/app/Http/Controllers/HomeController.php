<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

class HomeController extends Controller
{
    /**
     * Display the application home page.
     */
    public function index(): View
    {
        $pageTitle = 'Home';
        $appName = config('app.name', 'Cynaris Laravel Portal');
        $internName = 'Jerusha Pamella Felix';
        $role = 'Full Stack Development Intern';
        $assignmentLabel = 'Week 3 · Day 2 — Laravel Basics';
        $submissionCount = count(session('contact_submissions', []));
        $routeCount = $this->countApplicationRoutes();

        $stats = [
            [
                'label' => 'Web Routes',
                'value' => (string) $routeCount,
                'meta' => 'GET & POST named routes',
                'accent' => 'indigo',
            ],
            [
                'label' => 'Controllers',
                'value' => '2',
                'meta' => 'Home & Contact MVC handlers',
                'accent' => 'slate',
            ],
            [
                'label' => 'Blade Directives',
                'value' => '4+',
                'meta' => '@extends, @section, @yield, @include',
                'accent' => 'emerald',
            ],
            [
                'label' => 'Form Inquiries',
                'value' => (string) $submissionCount,
                'meta' => 'Validated in current session',
                'accent' => 'amber',
            ],
        ];

        $features = [
            [
                'tag' => 'Routing',
                'title' => 'Clean Named Web Routes',
                'description' => 'Seven GET and POST endpoints in routes/web.php mapped to dedicated controller actions with named route helpers.',
                'route' => 'dashboard',
                'linkText' => 'View route map',
            ],
            [
                'tag' => 'MVC',
                'title' => 'Structured Controllers',
                'description' => 'HomeController and ContactController keep request logic, validation, and view data separated from presentation markup.',
                'route' => 'about',
                'linkText' => 'Explore architecture',
            ],
            [
                'tag' => 'Blade',
                'title' => 'Reusable Template Layouts',
                'description' => 'Master layout powered by @yield paired with @extends, @section, and modular @include partials for nav, alerts, and cards.',
                'route' => 'dashboard',
                'linkText' => 'Inspect Blade usage',
            ],
            [
                'tag' => 'Security',
                'title' => 'CSRF & Input Validation',
                'description' => 'The contact workflow validates every field server-side, protects POST requests with @csrf, and escapes all output.',
                'route' => 'contact',
                'linkText' => 'Test contact form',
            ],
        ];

        $lifecycle = [
            ['step' => '01', 'title' => 'HTTP Request', 'detail' => 'Browser hits a named GET or POST endpoint in routes/web.php.'],
            ['step' => '02', 'title' => 'Controller Action', 'detail' => 'HomeController or ContactController prepares data or validates input.'],
            ['step' => '03', 'title' => 'compact() Binding', 'detail' => 'Structured arrays and values are passed cleanly into the view layer.'],
            ['step' => '04', 'title' => 'Blade Rendering', 'detail' => 'Master layout composes @yield sections and @include partials safely.'],
        ];

        return view('pages.home', compact(
            'pageTitle',
            'appName',
            'internName',
            'role',
            'assignmentLabel',
            'stats',
            'features',
            'lifecycle'
        ));
    }

    /**
     * Display the about page explaining the assignment and MVC structure.
     */
    public function about(): View
    {
        $pageTitle = 'About';
        $internProfile = [
            'name' => 'Jerusha Pamella Felix',
            'role' => 'Full Stack Development Intern',
            'program' => 'Cynaris Internship Program',
            'module' => 'Week 3, Day 2 — Laravel Basics',
            'stack' => ['Laravel ' . app()->version(), 'PHP ' . PHP_VERSION, 'Blade', 'HTML5 & CSS3'],
        ];

        $milestones = [
            [
                'period' => 'Week 1',
                'title' => 'Git Workflow & Web Foundations',
                'summary' => 'Branching strategy, pull requests, conflict resolution, and semantic frontend layouts.',
                'status' => 'Completed',
            ],
            [
                'period' => 'Week 2',
                'title' => 'JavaScript, DOM & Mini Challenge',
                'summary' => 'ES6 fundamentals, DOM manipulation, and the interactive Expense Tracker application.',
                'status' => 'Completed',
            ],
            [
                'period' => 'Week 3 · Day 1',
                'title' => 'Core PHP Fundamentals',
                'summary' => 'Variables, arrays, loops, functions, superglobals, validation, and XSS-safe form handling.',
                'status' => 'Completed',
            ],
            [
                'period' => 'Week 3 · Day 2',
                'title' => 'Laravel Basics & Blade MVC',
                'summary' => 'Routing, controllers, compact() data binding, reusable Blade templates, CSRF forms, and safe .env config.',
                'status' => 'Current Module',
            ],
        ];

        $mvcLayers = [
            [
                'layer' => 'Routes',
                'file' => 'routes/web.php',
                'responsibility' => 'Maps incoming HTTP methods and URIs to named controller actions.',
            ],
            [
                'layer' => 'Controllers',
                'file' => 'app/Http/Controllers/{Home,Contact}Controller.php',
                'responsibility' => 'Prepares view data with compact(), validates contact submissions, and manages session flashes.',
            ],
            [
                'layer' => 'Views & Partials',
                'file' => 'resources/views/{layouts,partials,pages}/*.blade.php',
                'responsibility' => 'Renders responsive, auto-escaped HTML using @extends, @section, @yield, and @include.',
            ],
            [
                'layer' => 'Configuration',
                'file' => '.env (ignored) & .env.example',
                'responsibility' => 'Separates environment-specific settings and secrets from version-controlled source code.',
            ],
        ];

        $securityPractices = [
            'Environment file (.env), vendor/, and generated keys are excluded from Git.',
            'All POST forms include Laravel @csrf tokens to prevent cross-site request forgery.',
            'Blade {{ }} syntax automatically escapes output to mitigate XSS vulnerabilities.',
            'Server-side $request->validate() enforces input rules even if HTML5 attributes are bypassed.',
            'Post/Redirect/Get (PRG) pattern prevents accidental duplicate form submissions on refresh.',
        ];

        return view('pages.about', compact(
            'pageTitle',
            'internProfile',
            'milestones',
            'mvcLayers',
            'securityPractices'
        ));
    }

    /**
     * Display the dashboard page with route inventory, Blade status, and inquiries.
     */
    public function dashboard(): View
    {
        $pageTitle = 'Dashboard';
        $submissions = session('contact_submissions', []);
        $recentSubmissions = array_slice($submissions, 0, 5);
        $totalSubmissions = count($submissions);

        $routeInventory = [
            ['method' => 'GET', 'uri' => '/', 'name' => 'home', 'action' => 'HomeController@index', 'purpose' => 'Landing page overview'],
            ['method' => 'GET', 'uri' => '/about', 'name' => 'about', 'action' => 'HomeController@about', 'purpose' => 'Internship & MVC architecture'],
            ['method' => 'GET', 'uri' => '/dashboard', 'name' => 'dashboard', 'action' => 'HomeController@dashboard', 'purpose' => 'System metrics & route map'],
            ['method' => 'GET', 'uri' => '/contact', 'name' => 'contact', 'action' => 'ContactController@show', 'purpose' => 'Contact page & form'],
            ['method' => 'POST', 'uri' => '/contact', 'name' => 'contact.submit', 'action' => 'ContactController@submit', 'purpose' => 'Validate & save inquiry'],
            ['method' => 'GET', 'uri' => '/contact/submissions', 'name' => 'contact.submissions', 'action' => 'ContactController@submissions', 'purpose' => 'View submitted inquiries'],
            ['method' => 'POST', 'uri' => '/contact/submissions/clear', 'name' => 'contact.clear', 'action' => 'ContactController@clear', 'purpose' => 'Clear session inquiries'],
        ];

        $getRouteCount = count(array_filter($routeInventory, fn (array $r): bool => $r['method'] === 'GET'));
        $postRouteCount = count(array_filter($routeInventory, fn (array $r): bool => $r['method'] === 'POST'));

        $stats = [
            [
                'label' => 'Total Routes',
                'value' => (string) count($routeInventory),
                'meta' => $getRouteCount . ' GET · ' . $postRouteCount . ' POST',
                'accent' => 'indigo',
            ],
            [
                'label' => 'Controllers',
                'value' => '2',
                'meta' => 'HomeController & ContactController',
                'accent' => 'slate',
            ],
            [
                'label' => 'Session Inquiries',
                'value' => (string) $totalSubmissions,
                'meta' => $totalSubmissions === 1 ? '1 message recorded' : $totalSubmissions . ' messages recorded',
                'accent' => 'emerald',
            ],
            [
                'label' => 'Laravel Version',
                'value' => 'v' . explode('.', app()->version())[0],
                'meta' => 'Framework ' . app()->version(),
                'accent' => 'amber',
            ],
        ];

        $bladeChecklist = [
            ['directive' => '@extends', 'usage' => "All 5 page views extend 'layouts.app'", 'status' => 'Implemented'],
            ['directive' => '@section', 'usage' => 'Defines title, meta_description, content & scripts', 'status' => 'Implemented'],
            ['directive' => '@yield', 'usage' => 'Master layout yields page title, styles, content & scripts', 'status' => 'Implemented'],
            ['directive' => '@include', 'usage' => 'Reuses navbar, flash alerts, stat-card & footer partials', 'status' => 'Implemented'],
            ['directive' => 'compact()', 'usage' => 'Used in every HomeController & ContactController view response', 'status' => 'Implemented'],
        ];

        // Non-sensitive runtime metadata only (never expose APP_KEY or secrets).
        $environmentSummary = [
            'App Name' => (string) config('app.name'),
            'Environment' => app()->environment(),
            'Debug Mode' => config('app.debug') ? 'Enabled (local)' : 'Disabled',
            'PHP Version' => PHP_VERSION,
            'Laravel Version' => app()->version(),
            'Session Driver' => (string) config('session.driver'),
            'Cache Store' => (string) config('cache.default'),
            'Queue Connection' => (string) config('queue.default'),
            'App URL' => (string) config('app.url'),
        ];

        return view('pages.dashboard', compact(
            'pageTitle',
            'stats',
            'routeInventory',
            'bladeChecklist',
            'environmentSummary',
            'recentSubmissions',
            'totalSubmissions'
        ));
    }

    /**
     * Count custom web routes registered on our two controllers.
     */
    private function countApplicationRoutes(): int
    {
        $routes = collect(Route::getRoutes()->getRoutes());

        return $routes->filter(function ($route): bool {
            $action = $route->getActionName();

            return str_contains($action, HomeController::class)
                || str_contains($action, ContactController::class);
        })->count();
    }
}
