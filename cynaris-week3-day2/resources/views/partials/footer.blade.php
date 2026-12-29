<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <p class="footer-brand">{{ config('app.name', 'Cynaris Laravel Portal') }}</p>
            <p class="footer-copy">
                Cynaris Full Stack Development Internship — Week 3, Day 2: Laravel Basics.
                Built with Routing, MVC Controllers, Blade Templating, and CSRF-protected forms.
            </p>
        </div>

        <div>
            <h2 class="footer-heading">Navigation</h2>
            <ul class="footer-links">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                <li><a href="{{ route('contact.submissions') }}">Submissions</a></li>
            </ul>
        </div>

        <div>
            <h2 class="footer-heading">Runtime Stack</h2>
            <ul class="footer-meta">
                <li>Laravel v{{ app()->version() }}</li>
                <li>PHP v{{ PHP_VERSION }}</li>
                <li>Environment: {{ app()->environment() }}</li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <span>&copy; {{ date('Y') }} Jerusha Pamella Felix · Cynaris Internship Demo</span>
        <span>Safe local environment · No credentials committed</span>
    </div>
</footer>
