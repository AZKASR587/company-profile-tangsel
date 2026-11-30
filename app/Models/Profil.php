<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected $fillable = ['nama_instansi', 'visi_misi', 'deskripsi', 'alamat'];
}