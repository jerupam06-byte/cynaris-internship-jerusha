<footer class="site-footer">
    <div class="container footer-inner">
        <div>
            <p class="footer-title">Cynaris Journal &mdash; Blog CRUD Application</p>
            <p class="footer-meta">
                Built with Laravel {{ app()->version() }}, Eloquent ORM, Form Requests, Blade &amp; SQLite &middot; Week 3, Day 5 Internship Task
            </p>
        </div>
        <div class="footer-links">
            <a href="{{ route('posts.index') }}">Browse Posts</a>
            <a href="{{ route('posts.create') }}">Write a Post</a>
        </div>
    </div>
</footer>
