<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekening_belanja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_anggaran_id')->constrained('tahun_anggaran')->cascadeOnDelete();
            $table->foreignId('sub_kegiatan_id')->constrained('sub_kegiatan')->cascadeOnDelete();
            $table->string('kode');
            $table->string('nama');
            $table->decimal('pagu', 20, 2)->default(0);
            $table->string('jenis_belanja')->nullable(); // Belanja Pegawai, Barang Jasa, Modal, dll
            $table->text('keterangan')->nullable();
            // Rencana bulanan per rekening
            $table->decimal('januari', 20, 2)->default(0);
            $table->decimal('februari', 20, 2)->default(0);
            $table->decimal('maret', 20, 2)->default(0);
            $table->decimal('april', 20, 2)->default(0);
            $table->decimal('mei', 20, 2)->default(0);
            $table->decimal('juni', 20, 2)->default(0);
            $table->decimal('juli', 20, 2)->default(0);
            $table->decimal('agustus', 20, 2)->default(0);
            $table->decimal('september', 20, 2)->default(0);
            $table->decimal('oktober', 20, 2)->default(0);
            $table->decimal('november', 20, 2)->default(0);
            $table->decimal('desember', 20, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekening_belanja');
    }
};
