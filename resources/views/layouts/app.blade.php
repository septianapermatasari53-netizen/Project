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
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-red-custom shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="/">
                <span class="bg-white text-red-custom px-2 py-1 rounded me-1">NT</span> ITBP PORTAL
            </a>
            <div class="collapse navbar-collapse show">
                <ul class="navbar-nav ms-auto flex-row gap-3">
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold active border-bottom border-white border-2" href="/projects">IT Projects</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="/about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="/contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    
    <div class="container pb-5">
        @yield('content')
    </div>

    <footer class="bg-white text-center py-3 border-top mt-auto">
        <p class="mb-0 text-muted small">&copy; 2026 <strong class="text-red-custom">PT Nusantara Tech</strong> - IT Business Partner</p>
    </footer>

</body>
</html>