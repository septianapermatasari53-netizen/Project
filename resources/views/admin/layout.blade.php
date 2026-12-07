<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - PT Nusantara Tech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-red-custom { background-color: #dc3545 !important; }
        .text-red-custom { color: #dc3545 !important; }
        .border-red-custom { border-top: 4px solid #dc3545 !important; }
        .btn-purple,
        .btn-red-custom {
            background-color: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }
        .btn-purple:hover,
        .btn-red-custom:hover {
            background-color: #bb2d3b;
            border-color: #b02a37;
            color: #fff;
        }
        .sidebar-admin {
            background-color: #ffffff;
            border-right: 1px solid #dee2e6;
            min-height: calc(100vh - 112px);
        }
        .sidebar-admin .nav-link {
            color: #334155;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 4px;
            font-weight: 500;
        }
        .sidebar-admin .nav-link:hover {
            background-color: #fff5f5;
            color: #dc3545;
        }
        .sidebar-admin .nav-link.active {
            background-color: #dc3545;
            color: #ffffff;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Navbar Atas Senada dengan Portal Publik -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-red-custom shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold text-white" href="{{ route('home') }}">
                <span class="bg-white text-red-custom px-2 py-1 rounded me-1">NT</span> ITBP PORTAL
            </a>
            <div class="collapse navbar-collapse show">
                <ul class="navbar-nav ms-auto flex-row align-items-center gap-3">
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="{{ route('projects.public') }}">IT Projects</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="{{ route('about') }}">About Us</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="{{ route('contact') }}">Contact</a></li>
                    <li class="nav-item ms-2">
                        <span class="badge bg-white text-red-custom py-2 px-3">Admin Panel</span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid flex-grow-1">
        <div class="row">
            <!-- Sidebar Admin -->
            <aside class="col-md-3 col-lg-2 sidebar-admin p-3">
                <div class="mb-3 pb-2 border-bottom">
                    <div class="small text-muted">Login sebagai:</div>
                    <div class="fw-bold text-dark">{{ session('admin_name') }}</div>
                    <div class="small text-muted">{{ session('admin_email') }}</div>
                </div>

                <div class="small text-uppercase text-muted fw-bold mb-2 px-2">Menu Admin</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">
                            Manajemen Proyek
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}">
                            Artikel & Berita
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}" href="{{ route('admin.galleries.index') }}">
                            Galeri Kegiatan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.company.*') ? 'active' : '' }}" href="{{ route('admin.company.edit') }}">
                            Profil Perusahaan
                        </a>
                    </li>
                </ul>

                <hr>

                <div class="d-grid gap-2">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">Lihat Portal Publik</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">Logout</button>
                    </form>
                </div>
            </aside>

            <!-- Konten Utama -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <footer class="bg-white text-center py-3 border-top mt-auto">
        <p class="mb-0 text-muted small">&copy; 2026 <strong class="text-red-custom">PT Nusantara Tech</strong> - IT Business Partner</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>