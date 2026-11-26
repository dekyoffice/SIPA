<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jejak_audit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_anggaran_id')->nullable()->constrained('tahun_anggaran')->nullOnDelete();
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('nama_pengguna');
            $table->string('role_pengguna');
            $table->string('aksi'); // LOGIN, TAMBAH, UBAH, HAPUS, UNGGAH, dll
            $table->string('jenis_entitas'); // Modul: Program, Realisasi, DPA, dll
            $table->string('nama_entitas')->nullable();
            $table->text('nilai_lama')->nullable();
            $table->text('nilai_baru')->nullable();
            $table->text('detail')->nullable();
            $table->string('alamat_ip')->nullable();
            $table->timestamp('terjadi_pada');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jejak_audit');
    }
};
