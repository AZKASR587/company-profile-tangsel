<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tpu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tpu',
        'lokasi',
        'luas_ha',
        'kapasitas',
        'penanggung_jawab',
        'gambar',
        'deskripsi'
    ];
}