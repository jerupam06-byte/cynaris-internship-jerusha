<header class="site-header">
    <div class="container header-inner">
        <a href="{{ route('posts.index') }}" class="brand" aria-label="Cynaris Journal Home">
            <span class="brand-mark" aria-hidden="true">CJ</span>
            <span class="brand-text">
                <strong>Cynaris Journal</strong>
                <span>Week 3 &middot; Day 5 CRUD</span>
            </span>
        </a>

        <button
            type="button"
            class="nav-toggle"
            id="navToggle"
            aria-label="Toggle navigation menu"
            aria-controls="primaryNav"
            aria-expanded="false"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav id="primaryNav" class="primary-nav" aria-label="Primary navigation">
            <a
                href="{{ route('posts.index') }}"
                class="nav-link {{ request()->routeIs('home', 'posts.index') && !request('status') ? 'is-active' : '' }}"
            >
                All Posts
            </a>
            <a
                href="{{ route('posts.index', ['status' => 'published']) }}"
                class="nav-link {{ request('status') === 'published' ? 'is-active' : '' }}"
            >
                Published
            </a>
            <a
                href="{{ route('posts.index', ['status' => 'draft']) }}"
                class="nav-link {{ request('status') === 'draft' ? 'is-active' : '' }}"
            >
                Drafts
            </a>
            <a
                href="{{ route('posts.create') }}"
                class="btn btn-primary btn-sm nav-cta"
            >
                + New Post
            </a>
        </nav>
    </div>
</header>
