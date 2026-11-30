@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Tombol Kembali & Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/tpu" class="text-success text-decoration-none">Daftar TPU</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail TPU</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="row g-0">
            <!-- Kolom Gambar -->
            <div class="col-md-5 bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center p-4">
                <img src="{{ asset($tpu->gambar) }}" alt="{{ $tpu->nama_tpu }}" class="img-fluid rounded-3 w-100 object-fit-cover shadow-sm" style="max-height: 350px;" onerror="this.src='https://via.placeholder.com/400x300?text=TPU+Tangsel'">
            </div>

            <!-- Kolom Informasi Lengkap -->
            <div class="col-md-7">
                <div class="card-body p-4 p-lg-5 d-flex flex-column justify-content-between h-100">
                    <div>
                        <span class="badge bg-success mb-2 px-3 py-2">Terkelola Resmi Pemkot Tangsel</span>
                        <h2 class="text-success fw-bold mb-3">{{ $tpu->nama_tpu }}</h2>
                        
                        <p class="text-muted mb-4">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $tpu->lokasi }}
                        </p>

                        <h5 class="fw-bold text-dark mb-2">Deskripsi Lokasi</h5>
                        <p class="text-secondary mb-4 lh-base">
                            {{ $tpu->deskripsi }}
                        </p>

                        <!-- Kotak Informasi Detail Data -->
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 border">
                                    <span class="d-block text-muted small">Luas Area</span>
                                    <span class="fw-bold text-success fs-5">{{ $tpu->luas_ha }} Hektar</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 border">
                                    <span class="d-block text-muted small">Kapasitas</span>
                                    <span class="fw-bold text-dark fs-5">{{ $tpu->kapasitas }} Petak</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 bg-light rounded-3 border">
                                    <span class="d-block text-muted small">Penanggung Jawab Lapangan</span>
                                    <span class="fw-bold text-dark">{{ $tpu->penanggung_jawab }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Kembali -->
                    <div>
                        <a href="/tpu" class="btn btn-secondary px-4 fw-semibold">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar TPU
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection