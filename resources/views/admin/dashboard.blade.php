<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Company Profile Tangsel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">Admin Company Profile Tangsel</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small">
                    Halo, {{ session('admin_name') ?? auth()->user()->name ?? 'Admin' }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="mb-4">
            <h3 class="fw-bold mb-1">Dashboard Admin</h3>
            <p class="text-muted mb-0">Dinas Perumahan Rakyat, Kawasan Permukiman dan Pertanahan — Kota Tangerang Selatan</p>
        </div>

        <!-- Ringkasan Data TPU (Tempat) -->
        <h6 class="text-uppercase text-muted fw-semibold small mb-2">Ringkasan Data TPU (Tempat)</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Data TPU</div>
                        <h2 class="fw-bold text-success mt-1 mb-0">{{ $totalTpu ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Kapasitas Makam</div>
                        <h2 class="fw-bold text-success mt-1 mb-0">{{ number_format($totalKapasitas ?? 0) }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Data Users -->
        <h6 class="text-uppercase text-muted fw-semibold small mb-2">Ringkasan Data Users</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Pengguna / Admin Terdaftar</div>
                        <h2 class="fw-bold text-success mt-1 mb-0">{{ $totalUsers ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <div class="text-muted small">Akun Sedang Aktif</div>
                        <div class="fw-semibold mt-1">{{ auth()->user()->email ?? session('admin_name') ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Pengelolaan Terpisah -->
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-2">
                            <i class="bi bi-geo-alt-fill text-success me-1"></i>Kelola Data TPU (Tempat)
                        </h5>
                        <p class="text-muted small mb-3">
                            Tambah, ubah, hapus data lokasi TPU, kapasitas makam, serta cetak laporan PDF.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.tpu.index') }}" class="btn btn-success btn-sm">
                                Kelola Data TPU & Report PDF
                            </a>
                            <a href="{{ url('/tpu') }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                Halaman Publik TPU
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-2">
                            <i class="bi bi-people-fill text-success me-1"></i>Kelola Data Users
                        </h5>
                        <p class="text-muted small mb-3">
                            Lihat daftar akun pengguna/admin, tambah akun baru, atau atur akses pengguna sistem.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-success btn-sm">
                                Kelola Data Users
                            </a>
                            <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                Lihat Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>