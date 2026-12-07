<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal IT Business Partner - Nusantara Tech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .bg-red-custom { background-color: #dc3545 !important; }
        .text-red-custom { color: #dc3545 !important; }
        .border-red-custom { border-top: 4px solid #dc3545 !important; }
        .btn-red-custom { background-color: #dc3545; border-color: #dc3545; color: #fff; }
        .btn-red-custom:hover { background-color: #bb2d3b; border-color: #b02a37; color: #fff; }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-red-custom shadow-sm {{ session('admin_logged_in') ? '' : 'mb-4' }}">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="{{ route('home') }}">
                <span class="bg-white text-red-custom px-2 py-1 rounded me-1">NT</span> ITBP PORTAL
            </a>
            <div class="collapse navbar-collapse show">
                <ul class="navbar-nav ms-auto flex-row align-items-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('home') ? 'fw-bold active border-bottom border-white border-2' : 'fw-semibold' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('projects.public') ? 'fw-bold active border-bottom border-white border-2' : 'fw-semibold' }}" href="{{ route('projects.public') }}">IT Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('about') ? 'fw-bold active border-bottom border-white border-2' : 'fw-semibold' }}" href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('contact') ? 'fw-bold active border-bottom border-white border-2' : 'fw-semibold' }}" href="{{ route('contact') }}">Contact</a>
                    </li>

                    @if (session('admin_logged_in'))
                        <li class="nav-item ms-2">
                            <a class="btn btn-light btn-sm fw-bold text-red-custom" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                        </li>
                    @else
                        <li class="nav-item ms-2">
                            <a class="btn btn-outline-light btn-sm fw-semibold" href="{{ route('login') }}">Login Admin</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    @if (session('admin_logged_in'))
        <div class="bg-white border-bottom shadow-sm mb-4 py-2">
            <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="small text-muted">
                    Mode Admin aktif (<strong class="text-dark">{{ session('admin_name') }}</strong>) &mdash;
                    <a href="{{ route('admin.dashboard') }}" class="text-red-custom fw-semibold text-decoration-none">Dashboard</a> &bull;
                    <a href="{{ route('admin.projects.index') }}" class="text-red-custom fw-semibold text-decoration-none">Kelola Proyek</a> &bull;
                    <a href="{{ route('admin.articles.index') }}" class="text-red-custom fw-semibold text-decoration-none">Kelola Artikel</a> &bull;
                    <a href="{{ route('admin.galleries.index') }}" class="text-red-custom fw-semibold text-decoration-none">Kelola Galeri</a> &bull;
                    <a href="{{ route('admin.company.edit') }}" class="text-red-custom fw-semibold text-decoration-none">Profil Perusahaan</a>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">Logout</button>
                </form>
            </div>
        </div>
    @endif

    <div class="container pb-5">
        @yield('content')
    </div>

    <footer class="bg-white text-center py-3 border-top mt-auto">
        <p class="mb-0 text-muted small">&copy; 2026 <strong class="text-red-custom">PT Nusantara Tech</strong> - IT Business Partner</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>