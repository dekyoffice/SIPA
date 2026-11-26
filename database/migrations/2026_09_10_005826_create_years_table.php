<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahun_anggaran', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun')->unique();
            $table->string('nama'); // e.g. "Tahun Anggaran 2026"
            $table->boolean('is_aktif')->default(false);
            $table->boolean('is_terkunci')->default(false);
            $table->enum('status_anggaran', ['DRAFT', 'VALIDASI', 'BALANCE', 'FINAL'])->default('DRAFT');
            $table->text('catatan')->nullable();
            $table->timestamp('finalisasi_pada')->nullable();
            $table->foreignId('finalisasi_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tahun_anggaran');
    }
};
