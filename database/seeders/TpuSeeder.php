<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tpu;

class TpuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_tpu' => 'TPU Sarimulya',
                'lokasi' => 'Setu, Tangerang Selatan',
                'luas_ha' => 20.00,
                'kapasitas' => 2000,
                'penanggung_jawab' => 'Agus Mulyadi',
                'gambar' => 'images/tpu_sarimulya.jpg',
                'deskripsi' => 'Area pemakaman publik yang melayani wilayah Setu dan sekitarnya.'
            ],
            [
                'nama_tpu' => 'TPU Babakan',
                'lokasi' => 'Babakan, Setu, Tangerang Selatan',
                'luas_ha' => 4.00,
                'kapasitas' => 1652,
                'penanggung_jawab' => 'Agus Mulyadi',
                'gambar' => 'images/tpu_Babakan 4.jpg',
                'deskripsi' => 'Pusat area pemakaman di wilayah kecamatan Setu.'
            ],
            [
                'nama_tpu' => 'TPU Bingbin',
                'lokasi' => 'Serpong, Kec. Serpong, Kota Tangerang Selatan',
                'luas_ha' => 1.74,
                'kapasitas' => 749,
                'penanggung_jawab' => 'Agus Mulyadi',
                'gambar' => 'images/tpu_bingbin.jpg',
                'deskripsi' => 'Fasilitas pemakaman lingkungan yang dikelola secara tertib.'
            ],
            [
                'nama_tpu' => 'TPU Jelupang',
                'lokasi' => 'Jelupang, Serpong Utara, Tangerang Selatan',
                'luas_ha' => 1.09,
                'kapasitas' => 2986,
                'penanggung_jawab' => 'Agus Mulyadi',
                'gambar' => 'images/TPU Jelupang 2.jpg',
                'deskripsi' => 'Area pemakaman publik di wilayah Serpong Utara.'
            ],
            [
                'nama_tpu' => 'TPU Jurangmangu Timur',
                'lokasi' => 'Jurangmangu Timur, Pondok Aren, Tangerang Selatan',
                'luas_ha' => 0.39,
                'kapasitas' => 1500,
                'penanggung_jawab' => 'Agus Mulyadi',
                'gambar' => 'images/TPU Jurtim.jpg',
                'deskripsi' => 'Area pemakaman publik dengan fasilitas perawatan makam yang tertib di Pondok Aren.'
            ],
            [
                'nama_tpu' => 'TPU Jurangmangu Barat',
                'lokasi' => 'Jurangmangu Barat, Pondok Aren, Tangerang Selatan',
                'luas_ha' => 4.00,
                'kapasitas' => 6655,
                'penanggung_jawab' => 'Agus Mulyadi',
                'gambar' => 'images/TPU Jurbar.jpg',
                'deskripsi' => 'Fasilitas TPU yang melayani warga Kelurahan Jurangmangu Barat.'
            ],
            [
                'nama_tpu' => 'TPU Jombang',
                'lokasi' => 'Jl. Jombang Raya, Ciputat, Tangerang Selatan',
                'luas_ha' => 2.00,
                'kapasitas' => 4000,
                'penanggung_jawab' => 'Agus Mulyadi',
                'gambar' => 'images/TPU Jombang.jpg',
                'deskripsi' => 'Tempat Pemakaman Umum utama yang dikelola oleh Pemkot Tangsel di wilayah Ciputat.'
            ],
            [
                'nama_tpu' => 'TPU Pondok Benda',
                'lokasi' => 'Pondok Benda, Pamulang, Tangerang Selatan',
                'luas_ha' => 4.63,
                'kapasitas' => 8070,
                'penanggung_jawab' => 'Agus Mulyadi',
                'gambar' => 'images/TPU Pondok Benda.jpg',
                'deskripsi' => 'TPU yang dikelola dengan sistem zonasi pemakaman di wilayah Pamulang.'
            ],
            [
                'nama_tpu' => 'TPU Islam Jelupang',
                'lokasi' => 'Jelupang, Serpong Utara, Tangerang Selatan',
                'luas_ha' => 10.91,
                'kapasitas' => 5000,
                'penanggung_jawab' => 'Agus Mulyadi',
                'gambar' => 'images/tpu jelupang islam.jpg',
                'deskripsi' => 'Area pemakaman khusus muslim yang tertata rapi di wilayah Serpong Utara.'
            ],
            [
                'nama_tpu' => 'TPU Jelupang Non Muslim',
                'lokasi' => 'Jelupang, Serpong Utara, Tangerang Selatan',
                'luas_ha' => 1.50,
                'kapasitas' => 39,
                'penanggung_jawab' => 'Agus Mulyadi',
                'gambar' => 'images/tpu_jelupang_nonmuslim.jpg',
                'deskripsi' => 'Area pemakaman khusus non-muslim yang tertata rapi di wilayah Serpong Utara.'
            ],
        ];

        foreach ($data as $item) {
            Tpu::create($item);
        }
    }
}