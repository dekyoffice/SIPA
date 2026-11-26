<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_bulanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_anggaran_id')->constrained('tahun_anggaran')->cascadeOnDelete();
            $table->tinyInteger('bulan'); // 1-12
            $table->string('nama_bulan');
            $table->decimal('target_persentase', 8, 2)->default(0); // Misal: 8.5 untuk 8.5%
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['tahun_anggaran_id', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_bulanan');
    }
};
