<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_anggaran_id')->constrained('tahun_anggaran')->cascadeOnDelete();
            $table->foreignId('kegiatan_id')->constrained('kegiatan')->cascadeOnDelete();
            $table->string('kode');
            $table->string('nama');
            $table->decimal('pagu', 20, 2)->default(0);
            $table->string('target')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['Belum Dimulai', 'Dalam Proses', 'Selesai', 'Ditunda'])->default('Belum Dimulai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_kegiatan');
    }
};
