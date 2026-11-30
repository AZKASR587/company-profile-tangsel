@extends('layouts.app')

@section('content')
<div class="py-3">
    <!-- Header Section -->
    <div class="p-4 mb-4 bg-white rounded-4 shadow-sm border-0">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <span class="badge bg-success-subtle text-success fw-semibold px-3 py-1 rounded-pill d-inline-flex align-items-center gap-2 small mb-2">
                    <i class="bi bi-geo-alt-fill"></i> Informasi Publik TPU
                </span>
                <h1 class="fw-bold text-dark mb-1 fs-3">Data Tempat Pemakaman Umum (TPU)</h1>
                <p class="text-secondary mb-0 small">
                    Bidang Pertanahan dan Pemakaman — Dinas Perumahan Rakyat, Kawasan Permukiman dan Pertanahan Kota Tangerang Selatan
                </p>
            </div>

            <!-- Form Pencarian -->
            <div class="col-lg-5">
                <form action="{{ url('/tpu') }}" method="GET" class="d-flex gap-2">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama TPU, lokasi, atau penanggung jawab..."
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-success px-3 fw-medium">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(request('search'))
                        <a href="{{ url('/tpu') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Kartu TPU -->
    <div class="row g-4">
        @forelse($tpus as $tpu)
            @php
                // Cek path gambar baik dari folder storage maupun public/images
                $gambarUrl = null;
                if (!empty($tpu->gambar)) {
                    if (str_starts_with($tpu->gambar, 'http')) {
                        $gambarUrl = $tpu->gambar;
                    } elseif (file_exists(public_path('storage/' . $tpu->gambar))) {
                        $gambarUrl = asset('storage/' . $tpu->gambar);
                    } elseif (file_exists(public_path($tpu->gambar))) {
                        $gambarUrl = asset($tpu->gambar);
                    } elseif (file_exists(public_path('images/' . $tpu->gambar))) {
                        $gambarUrl = asset('images/' . $tpu->gambar);
                    }
                }

                $luasTpu = $tpu->luas ?? $tpu->luas_ha ?? $tpu->luas_lahan ?? '-';
            @endphp

            <div class="col-md-6 col-lg-4">
                <div class="card border-0 rounded-4 shadow-sm h-100 overflow-hidden">
                    @if($gambarUrl)
                        <img src="{{ $gambarUrl }}"
                             class="card-img-top"
                             alt="{{ $tpu->nama_tpu }}"
                             style="height: 195px; object-fit: cover;">
                    @else
                        <div class="bg-light text-secondary d-flex flex-column align-items-center justify-content-center border-bottom" style="height: 195px;">
                            <i class="bi bi-image fs-1 text-success opacity-50 mb-1"></i>
                            <span class="small text-muted">{{ $tpu->nama_tpu }}</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column p-4">
                        <h5 class="card-title fw-bold text-dark mb-1">{{ $tpu->nama_tpu }}</h5>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-geo-alt text-success me-1"></i>{{ $tpu->lokasi }}
                        </p>

                        <ul class="list-unstyled small text-secondary mb-4">
                            <li class="mb-1">
                                <strong class="text-dark">Luas:</strong> {{ $luasTpu }} Ha
                            </li>
                            <li class="mb-1">
                                <strong class="text-dark">Kapasitas:</strong> {{ number_format((float) $tpu->kapasitas) }}
                            </li>
                            <li>
                                <strong class="text-dark">Penanggung Jawab:</strong> {{ $tpu->penanggung_jawab }}
                            </li>
                        </ul>

                        <div class="mt-auto">
                            <a href="{{ route('tpu.show', $tpu->id) }}" class="btn btn-outline-success btn-sm w-100 fw-medium">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="p-4 bg-white rounded-4 shadow-sm text-center text-muted">
                    Data TPU tidak ditemukan.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection