@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Header Kontak -->
    <div class="text-center mb-5">
        <h2 class="text-success fw-bold display-6">Hubungi Kami</h2>
        <p class="text-muted fs-5">
            Dinas Perumahan Rakyat, Kawasan Permukiman dan Pertanahan<br>
            <span class="fw-semibold">Bidang Pertanahan dan Pemakaman Kota Tangerang Selatan</span>
        </p>
    </div>

    <div class="row g-4">
        <!-- Kolom Informasi Kontak & Jam Kerja -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-success mb-4 border-bottom pb-2">Informasi Kontak</h4>
                    
                    <div class="d-flex align-items-start mb-3">
                        <div class="bg-success text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Alamat Kantor</h6>
                            <p class="text-secondary small mb-0">
                                PERKANTORAN LENGKONG WETAN KOTA TANGERANG SELATAN JL. PROMOTER NO.3, LENGKONG WETAN, KEC. SERPONG, KOTA TANGERANG SELATAN, BANTEN 15310
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-3">
                        <div class="bg-success text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Telepon / WhatsApp</h6>
                            <p class="text-secondary small mb-0">(021) 7470-XXXX / +62 8XX-XXXX-XXXX</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-3">
                        <div class="bg-success text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Pertanyaan & Layanan</h6>
                            <p class="text-secondary small mb-0">disperkimta@tangerangselatankota.go.id</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-2">
                        <div class="bg-success text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Jam Pelayanan Kantor</h6>
                            <p class="text-secondary small mb-0">Senin - Jumat: 08:00 - 16:00 WIB</p>
                            <p class="text-muted small mb-0">Sabtu, Minggu & Hari Libur Nasional: Tutup</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Formulir Pesan / Aspirasi -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-success mb-3 border-bottom pb-2">Kirim Pesan / Pengaduan</h4>
                    <form action="#" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required>
                            </div>
                            <div class="col-md-6">
                                <label for="telepon" class="form-label fw-semibold">Nomor Telepon/HP</label>
                                <input type="tel" class="form-control" id="telepon" name="telepon" placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="col-md-6">
                                <label for="kategori" class="form-label fw-semibold">Kategori Layanan</label>
                                <select class="form-select" id="kategori" name="kategori">
                                    <option selected disabled>Pilih Kategori...</option>
                                    <option value="pemakaman">Informasi & Izin Pemakaman (IPTM)</option>
                                    <option value="pertanahan">Pengaduan / Urusan Pertanahan</option>
                                    <option value="lainnya">Pertanyaan Umum</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="pesan" class="form-label fw-semibold">Pesan / Pengaduan</label>
                                <textarea class="form-control" id="pesan" name="pesan" rows="4" placeholder="Tuliskan pesan atau kebutuhan informasi Anda di sini..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success px-4">Kirim Pesan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Peta Lokasi Google Maps -->
    <div class="mt-5">
        <h4 class="fw-bold text-dark mb-3">Lokasi Kantor</h4>
        <div class="rounded-3 overflow-hidden shadow-sm border" style="height: 350px;">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.709328227653!2d106.7042079!3d-6.3018899!2m3!1f0!0f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fa8be6d9cbab%3A0x8898eeae8c84d6b6!2sPemerintah%20Kota%20Tangerang%20Selatan!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</div>
@endsection