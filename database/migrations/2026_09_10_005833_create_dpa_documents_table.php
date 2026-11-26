<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_dpa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_anggaran_id')->constrained('tahun_anggaran')->cascadeOnDelete();
            $table->string('tahun');
            $table->enum('kategori', ['MURNI', 'PERUBAHAN']);
            $table->string('judul');
            $table->string('nomor_dpa')->nullable();
            $table->string('nama_berkas');
            $table->string('path_berkas');
            $table->unsignedBigInteger('ukuran_berkas')->default(0); // dalam bytes
            $table->integer('jumlah_halaman')->nullable();
            $table->text('catatan')->nullable();
            $table->enum('status', ['RESMI', 'DRAF_FINAL', 'DIARSIPKAN'])->default('RESMI');
            $table->foreignId('diunggah_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_dpa');
    }
};
