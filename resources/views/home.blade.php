@extends('layouts.app')

@section('content')
<div class="py-3">
    <!-- Hero Section -->
    <div class="p-4 mb-4 bg-white rounded-4 shadow-sm border-0 position-relative overflow-hidden">
        <div class="row align-items-center g-4">
            
            <!-- Teks & Informasi Utama -->
            <div class="col-lg-7">
                <!-- Badge -->
                <div class="mb-2">
                    <span class="badge bg-success-subtle text-success fw-semibold px-3 py-1.5 rounded-pill d-inline-flex align-items-center gap-2 small">
                        <i class="bi bi-shield-check"></i> Portal Resmi Pemerintah
                    </span>
                </div>

                <!-- Judul Dikecilkan (fs-2) agar tidak terlalu makan tempat -->
                <h1 class="fw-bold text-dark mb-2 fs-2 lh-sm">
                    Bidang Pertanahan & Pemakaman
                </h1>
                
                <!-- Deskripsi -->
                <p class="text-secondary mb-3 fs-6 lh-base" style="max-width: 540px;">
                    Dinas Perumahan Rakyat, Kawasan Permukiman dan Pertanahan (DPRKP) Kota Tangerang Selatan. Memberikan layanan informasi transparan seputar data Tempat Pemakaman Umum (TPU).
                </p>
                
                <!-- Tombol Aksi -->
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ url('/tpu') }}" class="btn btn-success px-4 py-2 shadow-sm fw-medium">
                        <i class="bi bi-geo-alt-fill me-1"></i> Jelajahi Data TPU
                    </a>
                    <a href="{{ url('/profil') }}" class="btn btn-outline-secondary px-4 py-2 fw-medium">
                        Profil Dinas
                    </a>
                </div>
            </div>

            <!-- Logo & Box Samping -->
            <div class="col-lg-5 text-center">
                <div class="position-relative p-3 rounded-4 bg-light d-flex flex-column align-items-center justify-content-center border" style="background-color: #f8fafc !important;">
                    
                    <!-- Background Pattern -->
                    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25 pointer-events-none" style="background-image: radial-gradient(circle, #cbd5e1 2px, transparent 2px); background-size: 14px 14px;"></div>

                    <div class="position-relative z-1 d-flex flex-column align-items-center py-2">
                        <!-- Lingkaran Logo -->
                        <div class="p-2 rounded-circle mb-2 bg-white shadow-sm d-flex align-items-center justify-content-center" style="width: 110px; height: 110px;">
                            <img src="{{ asset('images/images-_1_.jpg') }}" 
                                 alt="Logo DPRKP Tangsel" 
                                 class="img-fluid" 
                                 style="max-height: 75px; object-fit: contain;"
                                 onerror="this.onerror=null; this.remove(); document.getElementById('fallback-logo').classList.remove('d-none');">
                            
                            <!-- Fallback Icon -->
                            <div id="fallback-logo" class="d-none text-success">
                                <i class="bi bi-building-fill-check fs-2"></i>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-0 text-dark">DPRKP Kota Tangsel</h6>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Informasi / Fitur Singkat -->
    <div class="row g-3 text-center">
        <div class="col-md-4">
            <div class="p-3 bg-white rounded-4 shadow-sm border-0 h-100">
                <div class="text-success mb-2 fs-3">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
                <h6 class="fw-bold mb-1">Lokasi TPU Tersebar</h6>
                <p class="text-muted small mb-0">Informasi lengkap titik lokasi pemakaman di seluruh wilayah Tangsel.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 bg-white rounded-4 shadow-sm border-0 h-100">
                <div class="text-success mb-2 fs-3">
                    <i class="bi bi-bar-chart-line-fill"></i>
                </div>
                <h6 class="fw-bold mb-1">Data Kapasitas</h6>
                <p class="text-muted small mb-0">Transparansi data luas lahan, kapasitas makam, dan penanggung jawab.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 bg-white rounded-4 shadow-sm border-0 h-100">
                <div class="text-success mb-2 fs-3">
                    <i class="bi bi-telephone-inbound-fill"></i>
                </div>
                <h6 class="fw-bold mb-1">Layanan & Kontak</h6>
                <p class="text-muted small mb-0">Hubungi dinas terkait untuk pengurusan layanan pertanahan & pemakaman.</p>
            </div>
        </div>
    </div>
</div>
@endsection