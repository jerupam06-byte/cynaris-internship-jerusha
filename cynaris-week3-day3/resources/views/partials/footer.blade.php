<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <p class="footer-brand">{{ config('app.name', 'Cynaris Product Manager') }}</p>
            <p class="footer-copy">
                Cynaris Full Stack Development Internship — Week 3, Day 3: MVC Architecture.
                Product Management CRUD powered by Eloquent Models, Resource Controllers, Route Model Binding, and Blade Views.
            </p>
        </div>

        <div>
            <h2 class="footer-heading">Navigation</h2>
            <ul class="footer-links">
                <li><a href="{{ route('products.index') }}">Products</a></li>
                <li><a href="{{ route('products.create') }}">Add Product</a></li>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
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
        <span>MVC Architecture · Week 3, Day 3</span>
    </div>
</footer>
