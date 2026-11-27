<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ruang Bentuk — Engineering & Packaging')</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f6f2;
            color: #1f2421;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .section-badge {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            background-color: #e9e4dc;
            color: #4a453e;
        }
        .eyebrow {
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #9c6644;
            margin-bottom: 0.4rem;
        }
        .service-number {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.7rem;
            border-radius: 20px;
            background-color: #eceae4;
            color: #555;
            margin-bottom: 1rem;
        }
        .service-item, .performance-panel {
            background-color: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .service-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- HEADER / NAVBAR (Sama di semua halaman) -->
    <header class="sticky-top bg-white border-bottom">
        <nav class="navbar navbar-expand-lg navbar-light container py-3">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <span class="rounded-circle bg-dark text-white d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">RB</span>
                <span>Ruang Bentuk</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="mainNav">
                <ul class="navbar-nav gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('service') ? 'active fw-semibold' : '' }}" href="{{ route('service') }}">Service</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active fw-semibold' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active fw-semibold' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- KONTEN HALAMAN -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- FOOTER (Sama di semua halaman) -->
    <footer class="bg-dark text-light py-4 mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="mb-0 small">&copy; 2026 Ruang Bentuk. Engineering &amp; Specialty Packaging Studio.</p>
            <div class="d-flex gap-3 small">
                <a href="{{ route('home') }}" class="text-light text-decoration-none">Home</a>
                <a href="{{ route('service') }}" class="text-light text-decoration-none">Service</a>
                <a href="{{ route('about') }}" class="text-light text-decoration-none">About</a>
                <a href="{{ route('contact') }}" class="text-light text-decoration-none">Contact</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>