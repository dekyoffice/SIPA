<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indikator_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_anggaran_id')->constrained('tahun_anggaran')->cascadeOnDelete();
            $table->foreignId('sub_kegiatan_id')->constrained('sub_kegiatan')->cascadeOnDelete();
            $table->enum('jenis', ['OUTPUT', 'OUTCOME']);
            $table->text('tolok_ukur');
            $table->string('target_teks');
            $table->decimal('target_nilai', 15, 2)->nullable();
            $table->string('satuan')->nullable();
            $table->string('realisasi_teks')->nullable();
            $table->decimal('realisasi_nilai', 15, 2)->nullable();
            $table->foreignId('diperbarui_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indikator_kinerja');
    }
};
