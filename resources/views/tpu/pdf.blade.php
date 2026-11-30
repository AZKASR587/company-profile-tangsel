<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data TPU</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
        th { background-color: #efefef; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA TEMPAT PEMAKAMAN UMUM (TPU)<br>KOTA TANGERANG SELATAN</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama TPU</th>
                <th>Lokasi</th>
                <th>Luas (Ha)</th>
                <th>Kapasitas</th>
                <th>Penanggung Jawab</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tpus as $i => $tpu)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $tpu->nama_tpu }}</td>
                <td>{{ $tpu->lokasi }}</td>
                <td>{{ $tpu->luas_ha }}</td>
                <td>{{ $tpu->kapasitas }}</td>
                <td>{{ $tpu->penanggung_jawab }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>