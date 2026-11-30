@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-12 text-center">
            <h2 class="fw-bold text-success">Daftar Tempat Pemakaman Umum (TPU)</h2>
            <p class="text-muted">Bidang Pertanahan dan Pemakaman - Kota Tangerang Selatan</p>
        </div>
    </div>

    <div class="row">
        @foreach($tpus as $tpu)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <!-- Gambar TPU -->
                <img src="{{ asset($tpu->gambar) }}" class="card-img-top" alt="{{ $tpu->nama_tpu }}" style="height: 200px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/400x200?text=TPU+Tangsel'">
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-success fw-bold">{{ $tpu->nama_tpu }}</h5>
                    <p class="card-text text-muted small mb-2"><i class="bi bi-geo-alt-fill"></i> {{ $tpu->lokasi }}</p>
                    <p class="card-text flex-grow-1">{{ $tpu->deskripsi }}</p>
                    
                    <ul class="list-group list-group-flush small mb-3">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Luas Area:</span> <strong>{{ $tpu->luas_ha }} Hektar</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Kapasitas:</span> <strong>{{ $tpu->kapasitas }} Petak</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Penanggung Jawab:</span> <strong>{{ $tpu->penanggung_jawab }}</strong>
                        </li>
                    </ul>

                    <!-- Tombol Lihat Detail yang sudah aktif -->
                    <a href="{{ route('tpu.show', $tpu->id) }}" class="btn btn-outline-success w-100 fw-semibold mt-auto">Lihat Detail</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection