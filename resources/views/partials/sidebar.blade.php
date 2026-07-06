<!-- we have seprate header -->
<!-- <header class="navbar navbar-expand-md d-print-none">
    <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand" href="{{ url('/') }}">
            <span class="navbar-brand-text fw-bold">{{ config('app.name', 'URL Shortener') }}</span>
        </a>
    </div>
</header> -->

<aside class="navbar navbar-vertical navbar-expand-lg">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/dashboard') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-speedometer2"></i></span>
                        <span class="nav-link-title">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/dashboard/links') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-link-45deg"></i></span>
                        <span class="nav-link-title">Links</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/dashboard/analytics') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-graph-up"></i></span>
                        <span class="nav-link-title">Analytics</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/dashboard/qr-codes') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-qr-code"></i></span>
                        <span class="nav-link-title">QR Codes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/dashboard/profile') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-person"></i></span>
                        <span class="nav-link-title">Profile</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/dashboard/settings') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-gear"></i></span>
                        <span class="nav-link-title">Settings</span>
                    </a>
                </li>
                {{-- @auth

                @if(auth()->user()->hasRole('Admin'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/dashboard/admin') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-shield-lock"></i></span>
                <span class="nav-link-title">Admin</span>
                </a>
                </li>
                @endif
                @endauth --}}
            </ul>
        </div>
    </div>
</aside>