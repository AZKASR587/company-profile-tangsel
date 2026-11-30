<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bidang Pertanahan dan Pemakaman - Kota Tangerang Selatan</title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Vite Assets (Opsional jika pakai JS/SCSS sendiri) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
        <div class="container">
            <!-- Brand & Logo -->
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/">
                <img src="{{ asset('images.jpg') }}" alt="Logo Tangsel" style="height: 38px; width: auto;" class="bg-white rounded p-1 object-fit-contain" onerror="this.style.display='none'">
                <span>DPRKP - Pertanahan & Pemakaman</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active fw-semibold' : '' }}" href="/">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('profil*') ? 'active fw-semibold' : '' }}" href="/profil">Profil Dinas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('tpu*') ? 'active fw-semibold' : '' }}" href="/tpu">Data TPU</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('kontak*') ? 'active fw-semibold' : '' }}" href="/kontak">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4 flex-fill">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-auto border-top border-success border-3">
        <div class="container">
            <div class="row align-items-center justify-content-between g-3">
                <div class="col-md-6 text-md-start">
                    <h6 class="fw-bold mb-1 text-success">Dinas Perumahan Rakyat, Kawasan Permukiman dan Pertanahan</h6>
                    <p class="small text-muted mb-0">Pemerintah Kota Tangerang Selatan</p>
                </div>
                <div class="col-md-6 text-md-end text-muted small">
                    <p class="mb-0">&copy; {{ date('Y') }} Bidang Pertanahan & Pemakaman. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>