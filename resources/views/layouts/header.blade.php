{{-- resources/views/layouts/header.blade.php --}}
<nav class="navbar navbar-expand-lg bg-light shadow-sm fixed-top" aria-label="Main navigation">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('storage/images/user.png') }}" alt="Logo" width="32" height="32" class="me-2 rounded">
            <span class="visually-hidden">MyApp</span>
            <span class="ms-1">MyApp</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">

            <!-- LEFT MENU -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('features*') ? 'active' : '' }}" href="#" id="featuresDropdown"
                       role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Features
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="featuresDropdown">
                        <li><a class="dropdown-item" href="{{ route('home') }}">Feature 1</a></li>
                        <li><a class="dropdown-item" href="{{ route('home') }}">Feature 2</a></li>
                        <li><hr class="dropdown-divider"></li>

                        {{-- Submenu (multi-level) --}}
                        <li class="dropdown-submenu position-relative">
                            <a class="dropdown-item dropdown-toggle" href="#" data-bs-toggle="dropdown">More</a>
                            <ul class="dropdown-menu position-absolute start-100 top-0 mt-0">
                                <li><a class="dropdown-item" href="{{ route('home') }}">Sub A</a></li>
                                <li><a class="dropdown-item" href="{{ route('home') }}">Sub B</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Pricing</a>
                </li>
            </ul>

            <!-- SEARCH (optional) -->
            <form class="d-flex me-3" role="search" action="{{ route('home') }}" method="GET">
                <input class="form-control form-control-md me-2" type="search" name="q" placeholder="Search" aria-label="Search" value="{{ request('q') }}">
                {{-- <button class="btn btn-outline-dark btn-md" type="submit" aria-label="Submit search"><i class="fas fa-search"></i></button> --}}
            </form>

            <!-- RIGHT MENU -->
            <ul class="navbar-nav ms-auto align-items-center">
                {{-- Theme toggle --}}
                <li class="nav-item me-2">
                    <button id="themeToggle" class="btn btn-outline-dark btn-sm" aria-pressed="false" title="Toggle theme">
                        <i id="themeIcon" class="fas fa-moon"></i>
                        <span class="visually-hidden">Toggle theme</span>
                    </button>
                </li>

                {{-- Notifications --}}
                @auth
                    <li class="nav-item dropdown me-2">
                        <a class="nav-link position-relative" href="#" id="notifyDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            {{-- @if(auth()->user()->unreadNotifications()->count()) --}}
                                <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle p-1">
                                    {{-- {{ auth()->user()->unreadNotifications()->count() }} --}}
                                    <span class="visually-hidden">unread notifications</span>
                                </span>
                            {{-- @endif --}}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifyDropdown" style="min-width: 260px;">
                            <li class="dropdown-header">Notifications</li>
                            {{-- @forelse(auth()->user()->notifications()->latest()->limit(6)->get() as $note) --}}
                                <li>
                                    <a class="dropdown-item small" href="{{ $note->data['url'] ?? '#' }}">
                                        {!! Str::limit($note->data['message'] ?? 'Notification', 80) !!}
                                        {{-- <div class="text-muted small">{{ $note->created_at->diffForHumans() }}</div> --}}
                                    </a>
                                </li>
                            {{-- @empty --}}
                                <li><span class="dropdown-item small text-muted">No notifications</span></li>
                            {{-- @endforelse --}}
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-center small" href="{{ route('home') }}">View all</a></li>
                        </ul>
                    </li>
                @endauth

                {{-- Auth links / Profile --}}
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Sign in</a>
                    </li>
                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary btn-sm text-white ms-2" href="{{ route('register') }}">Sign up</a>
                        </li>
                    @endif
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ Auth::user()->avatar_url ?? asset('storage/images/user.png') }}" alt="Avatar" width="32" height="32" class="rounded-circle me-2">
                            <span class="d-none d-lg-inline">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item" href="{{ route('home') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('home') }}">Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('home') }}">Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Sign out</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>

        </div>
    </div>
</nav>

<!-- Spacing to account for fixed-top -->
<div class="pt-5"></div>
<br><br><br>
{{-- Minimal styles for multi-level dropdown --}}
<style>
    .dropdown-submenu > .dropdown-menu { display: none; }
    .dropdown-submenu:hover > .dropdown-menu { display: block; }
    /* Ensure submenu is shown on keyboard focus */
    .dropdown-submenu:focus-within > .dropdown-menu { display: block; }
    /* Adjust submenu position for small screens */
    @media (max-width: 991.98px) {
        .dropdown-submenu .dropdown-menu { position: static; transform: none; }
    }
</style>

{{-- Minimal JavaScript: submenu support + theme toggle persistence --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Enable dropdown-submenu click to open on touch devices
        document.querySelectorAll('.dropdown-submenu > a').forEach(function (el) {
            el.addEventListener('click', function (e) {
                const submenu = el.nextElementSibling;
                if (submenu && window.getComputedStyle(submenu).display === 'none') {
                    e.preventDefault();
                    // close other open submenus
                    document.querySelectorAll('.dropdown-submenu .dropdown-menu').forEach(m => { if (m !== submenu) m.style.display = 'none'; });
                    submenu.style.display = 'block';
                }
            });
        });

        // Theme toggle
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const setTheme = (theme) => {
            if (theme === 'light') {
                document.documentElement.setAttribute('data-bs-theme', 'light');
                themeIcon.className = 'fas fa-sun';
                themeToggle.setAttribute('aria-pressed', 'true');
            } else {
                document.documentElement.removeAttribute('data-bs-theme');
                themeIcon.className = 'fas fa-moon';
                themeToggle.setAttribute('aria-pressed', 'false');
            }
            localStorage.setItem('theme', theme);
        };
        // Initialize
        const saved = localStorage.getItem('theme') || 'dark';
        setTheme(saved);

        themeToggle.addEventListener('click', function () {
            setTheme(localStorage.getItem('theme') === 'light' ? 'dark' : 'light');
        });
    });
</script>
