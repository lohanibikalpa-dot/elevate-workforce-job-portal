<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Elevate Workforce Solutions')</title>

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    {{-- Custom Styles --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" />

    @stack('styles')
</head>
<body>

{{-- ============================================================
     NAVBAR — Reusable master layout component (Blade inheritance)
     ============================================================ --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
            <i class="bi bi-briefcase-fill me-2"></i>Elevate
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('jobs.*') ? 'active' : '' }}"
                       href="{{ route('jobs.index') }}">
                        <i class="bi bi-search me-1"></i>Browse Jobs
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>

                    @if(Auth::user()->isCompany())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('jobs.create') }}">
                            <i class="bi bi-plus-circle me-1"></i>Post a Job
                        </a>
                    </li>
                    @endif

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <span class="dropdown-item-text text-muted small">
                                    Logged in as <strong>{{ ucfirst(Auth::user()->role) }}</strong>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider" /></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm ms-2" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- ============================================================
     FLASH MESSAGES — Reusable alert section
     ============================================================ --}}
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

{{-- ============================================================
     MAIN CONTENT — Child views inject here via @yield('content')
     ============================================================ --}}
<main class="py-4">
    @yield('content')
</main>

{{-- ============================================================
     FOOTER
     ============================================================ --}}
<footer class="bg-dark text-light py-5 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold"><i class="bi bi-briefcase-fill me-2"></i>Elevate Workforce Solutions</h5>
                <p class="text-muted small">Connecting talent with opportunity across Nepal. Your career journey starts here.</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-semibold">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('jobs.index') }}" class="text-muted text-decoration-none">Browse Jobs</a></li>
                    @guest
                    <li><a href="{{ route('register') }}" class="text-muted text-decoration-none">Register</a></li>
                    <li><a href="{{ route('login') }}" class="text-muted text-decoration-none">Login</a></li>
                    @endguest
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-semibold">Contact</h6>
                <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>Kathmandu, Nepal</p>
                <p class="text-muted small mb-1"><i class="bi bi-envelope me-1"></i>info@elevate.com.np</p>
                <p class="text-muted small"><i class="bi bi-telephone me-1"></i>+977-01-XXXXXXX</p>
            </div>
        </div>
        <hr class="border-secondary" />
        <p class="text-center text-muted small mb-0">
            &copy; {{ date('Y') }} Elevate Workforce Solutions. Built with Laravel &amp; Bootstrap 5.
        </p>
    </div>
</footer>

{{-- Bootstrap 5 JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
