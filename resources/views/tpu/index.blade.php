<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data TPU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">← Dashboard Admin</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Tempat Pemakaman Umum (TPU)</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.tpu.pdf') }}" class="btn btn-danger">Cetak Report PDF</a>
                <a href="{{ route('admin.tpu.create') }}" class="btn btn-success">+ Tambah Data TPU</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama TPU</th>
                            <th>Lokasi</th>
                            <th>Luas (Ha)</th>
                            <th>Kapasitas</th>
                            <th>Penanggung Jawab</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tpus as $i => $tpu)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                @if($tpu->gambar)
                                    <img src="{{ asset($tpu->gambar) }}" width="70" height="50" style="object-fit: cover;" class="rounded">
                                @endif
                            </td>
                            <td>{{ $tpu->nama_tpu }}</td>
                            <td>{{ $tpu->lokasi }}</td>
                            <td>{{ $tpu->luas_ha }}</td>
                            <td>{{ $tpu->kapasitas }}</td>
                            <td>{{ $tpu->penanggung_jawab }}</td>
                            <td>
                                <a href="{{ route('admin.tpu.edit', $tpu->id) }}" class="btn btn-warning btn-sm">Ubah</a>
                                <form action="{{ route('admin.tpu.destroy', $tpu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data TPU.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>