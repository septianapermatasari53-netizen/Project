<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PT Nusantara Tech</title>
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

    <nav class="navbar navbar-expand-lg navbar-dark bg-red-custom shadow-sm mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="{{ route('home') }}">
                <span class="bg-white text-red-custom px-2 py-1 rounded me-1">NT</span> ITBP PORTAL
            </a>
            <div class="collapse navbar-collapse show">
                <ul class="navbar-nav ms-auto flex-row gap-3">
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="{{ route('projects.public') }}">IT Projects</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="{{ route('about') }}">About Us</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-auto pb-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 border-red-custom shadow-sm p-4 bg-white">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold text-red-custom mb-1">Login Admin</h4>
                        <p class="text-muted small mb-0">PT Nusantara Tech &mdash; ITBP Portal</p>
                    </div>

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Admin</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', 'admin@nusantaratech.co.id') }}"
                                required
                                autofocus
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password"
                                required
                            >
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-red-custom py-2 fw-semibold">Masuk ke Dashboard</button>
                        </div>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <a href="{{ route('home') }}" class="text-decoration-none small text-muted">&larr; Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white text-center py-3 border-top mt-auto">
        <p class="mb-0 text-muted small">&copy; 2026 <strong class="text-red-custom">PT Nusantara Tech</strong> - IT Business Partner</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>