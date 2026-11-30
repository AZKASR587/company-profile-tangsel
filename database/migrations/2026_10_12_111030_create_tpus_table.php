<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tpus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tpu');       // Field 1
            $table->string('lokasi');         // Field 2
            $table->decimal('luas_ha', 5, 2); // Field 3 (dalam Hektar)
            $table->integer('kapasitas');     // Field 4 (jumlah makam tersedia)
            $table->string('penanggung_jawab');// Field 5
            $table->string('gambar');         // Field 6 (path/URL gambar)
            $table->text('deskripsi');        // Tambahan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tpus');
    }
};