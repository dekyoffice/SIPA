<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dokumen_excel_studio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_anggaran_id')->constrained('tahun_anggaran')->cascadeOnDelete();
            $table->string('nama_file');
            $table->unsignedBigInteger('ukuran_bytes')->default(0);
            $table->string('tipe_format')->default('SPJ');
            $table->integer('jumlah_baris')->default(0);
            $table->integer('jumlah_transaksi')->default(0);
            $table->decimal('total_nominal', 20, 2)->default(0);
            $table->longText('workbook_json')->nullable();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_excel_studio');
    }
};
