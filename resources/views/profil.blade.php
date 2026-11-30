@extends('layouts.app')

@section('content')
<div class="container py-2">
    <!-- Breadcrumb Navigasi -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
            <li class="breadcrumb-item"><a href="/" class="text-success text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Profil Bidang</li>
        </ol>
    </nav>

    <!-- Header Profil -->
    <div class="border-bottom pb-3 mb-4">
        <h2 class="text-success fw-bold mb-2">Profil Bidang Pertanahan dan Pemakaman</h2>
        <p class="lead text-muted mb-0">
            Mendukung tata ruang dan penyediaan fasilitas umum serta pemakaman yang humanis, tertib, dan berkelanjutan di Kota Tangerang Selatan.
        </p>
    </div>

    <!-- Ringkasan Tugas & Fungsi -->
    <div class="row g-4 mb-4">
        <!-- Urusan Pertanahan -->
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-geo-alt-fill fs-4"></i>
                        </div>
                        <h4 class="card-title text-success mb-0">Urusan Pertanahan</h4>
                    </div>
                    <p class="card-text text-secondary lh-base">
                        Mengelola pengadaan tanah untuk kepentingan umum, fasilitasi penyelesaian sengketa tanah kas desa/aset daerah, serta koordinasi sertifikasi tanah milik pemerintah daerah.
                    </p>
                </div>
            </div>
        </div>

        <!-- Urusan Pemakaman -->
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-tree-fill fs-4"></i>
                        </div>
                        <h4 class="card-title text-success mb-0">Urusan Pemakaman</h4>
                    </div>
                    <p class="card-text text-secondary lh-base">
                        Melakukan perencanaan, pembangunan, tata kelola, dan pemeliharaan Tempat Pemakaman Umum (TPU) milik Pemkot Tangerang Selatan serta pelayanan retribusi pemakaman.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Layanan Utama -->
    <div class="bg-white rounded-3 p-4 border shadow-sm">
        <h4 class="fw-bold text-dark mb-3"><i class="bi bi-shield-check text-success me-2"></i>Fungsi Layanan Utama</h4>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="d-flex align-items-start p-3 bg-light rounded-3 h-100 border">
                    <i class="bi bi-check-circle-fill text-success fs-5 me-2 mt-1"></i>
                    <span class="text-secondary fw-medium">Pelayanan Pendaftaran & Izin Penggunaan Tanah Makam (IPTM)</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-start p-3 bg-light rounded-3 h-100 border">
                    <i class="bi bi-check-circle-fill text-success fs-5 me-2 mt-1"></i>
                    <span class="text-secondary fw-medium">Pengelolaan & Pemeliharaan Kebersihan Area TPU</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-start p-3 bg-light rounded-3 h-100 border">
                    <i class="bi bi-check-circle-fill text-success fs-5 me-2 mt-1"></i>
                    <span class="text-secondary fw-medium">Inventarisasi Aset & Pengadaan Tanah Fasilitas Umum</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection