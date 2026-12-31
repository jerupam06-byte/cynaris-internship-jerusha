<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <p class="footer-brand">{{ config('app.name', 'Cynaris Database Integration') }}</p>
            <p class="footer-copy">
                Cynaris Full Stack Development Internship — Week 3, Day 4: Database Integration.
                Demonstrating Laravel migrations, foreign keys with cascade delete, Eloquent relationships, factories, seeders, and eager loading.
            </p>
        </div>

        <div>
            <h2 class="footer-heading">Navigation</h2>
            <ul class="footer-links">
                <li><a href="{{ route('posts.index') }}">Posts &amp; Comments</a></li>
                <li><a href="{{ route('posts.schema') }}">DB Schema</a></li>
                <li><a href="{{ route('products.index') }}">Products</a></li>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>

        <div>
            <h2 class="footer-heading">Runtime Stack</h2>
            <ul class="footer-meta">
                <li>Laravel v{{ app()->version() }}</li>
                <li>PHP v{{ PHP_VERSION }}</li>
                <li>Database Driver: {{ config('database.default') }}</li>
                <li>Environment: {{ app()->environment() }}</li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <span>&copy; {{ date('Y') }} Jerusha Pamella Felix · Cynaris Internship Demo</span>
        <span>Database Integration · Week 3, Day 4</span>
    </div>
</footer>
