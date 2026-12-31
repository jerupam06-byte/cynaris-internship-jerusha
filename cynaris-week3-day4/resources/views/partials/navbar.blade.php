@php
    $navSubmissionCount = count(session('contact_submissions', []));
    $navItems = [
        ['route' => 'posts.index', 'match' => 'posts.*', 'label' => 'Posts'],
        ['route' => 'products.index', 'match' => 'products.*', 'label' => 'Products'],
        ['route' => 'home', 'match' => 'home', 'label' => 'Home'],
        ['route' => 'about', 'match' => 'about', 'label' => 'About'],
        ['route' => 'dashboard', 'match' => 'dashboard', 'label' => 'Dashboard'],
        ['route' => 'contact', 'match' => 'contact', 'label' => 'Contact'],
        ['route' => 'contact.submissions', 'match' => 'contact.submissions', 'label' => 'Submissions', 'badge' => $navSubmissionCount],
    ];
@endphp

<header class="site-header">
    <div class="container header-inner">
        <a href="{{ route('posts.index') }}" class="brand" aria-label="{{ config('app.name', 'Cynaris Database Integration') }} Home">
            <span class="brand-mark" aria-hidden="true">C</span>
            <span class="brand-text">
                <strong>{{ config('app.name', 'Cynaris Database Integration') }}</strong>
                <small>Week 3 · Day 4 · Database Integration</small>
            </span>
        </a>

        <button
            type="button"
            class="nav-toggle"
            id="nav-toggle"
            aria-expanded="false"
            aria-controls="primary-nav"
            aria-label="Toggle navigation menu"
        >
            <span class="nav-toggle-bar" aria-hidden="true"></span>
            <span class="nav-toggle-bar" aria-hidden="true"></span>
            <span class="nav-toggle-bar" aria-hidden="true"></span>
        </button>

        <nav id="primary-nav" class="primary-nav" aria-label="Primary navigation">
            <ul class="nav-list">
                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['match']); @endphp
                    <li>
                        <a
                            href="{{ route($item['route']) }}"
                            class="nav-link{{ $isActive ? ' is-active' : '' }}"
                            @if ($isActive) aria-current="page" @endif
                        >
                            <span>{{ $item['label'] }}</span>
                            @if (! empty($item['badge']))
                                <span class="nav-badge" aria-label="{{ $item['badge'] }} submitted inquiries">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</header>
