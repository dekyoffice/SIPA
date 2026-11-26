<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('realisasi_fisik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_anggaran_id')->constrained('tahun_anggaran')->cascadeOnDelete();
            $table->foreignId('sub_kegiatan_id')->constrained('sub_kegiatan')->cascadeOnDelete();
            $table->string('tahapan_pelaksanaan');
            $table->string('waktu')->nullable();
            $table->decimal('bobot_tahapan', 8, 2)->default(0); // % dari total
            // Capaian kumulatif per bulan (%)
            $table->decimal('januari', 8, 2)->default(0);
            $table->decimal('februari', 8, 2)->default(0);
            $table->decimal('maret', 8, 2)->default(0);
            $table->decimal('april', 8, 2)->default(0);
            $table->decimal('mei', 8, 2)->default(0);
            $table->decimal('juni', 8, 2)->default(0);
            $table->decimal('juli', 8, 2)->default(0);
            $table->decimal('agustus', 8, 2)->default(0);
            $table->decimal('september', 8, 2)->default(0);
            $table->decimal('oktober', 8, 2)->default(0);
            $table->decimal('november', 8, 2)->default(0);
            $table->decimal('desember', 8, 2)->default(0);
            $table->foreignId('diperbarui_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('realisasi_fisik');
    }
};
