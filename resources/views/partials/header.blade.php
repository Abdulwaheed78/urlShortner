<header class="navbar navbar-expand-md navbar-light d-print-none border-bottom bg-white">
    <div class="container-xl">
        <div class="navbar-nav flex-row order-md-last">
            @auth
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <span class="avatar avatar-sm bg-primary-lt">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="d-none d-md-inline ms-2">{{ auth()->user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="{{ url('/dashboard/profile') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}" class="px-3 py-2">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100">Logout</button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
        <div class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
            <strong>@yield('page_title', config('app.name', 'URL Shortener'))</strong>
        </div>
    </div>
</header>
