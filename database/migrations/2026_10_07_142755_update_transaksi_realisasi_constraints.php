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
        Schema::table('transaksi_realisasi', function (Blueprint $table) {
            // Drop existing cascade foreign keys
            $table->dropForeign(['rekening_belanja_id']);
            $table->dropForeign(['sub_kegiatan_id']);

            // Re-add with RESTRICT to prevent silent cascade deletions of SPJ transactions
            $table->foreign('rekening_belanja_id')
                ->references('id')
                ->on('rekening_belanja')
                ->restrictOnDelete();

            $table->foreign('sub_kegiatan_id')
                ->references('id')
                ->on('sub_kegiatan')
                ->restrictOnDelete();

            // Add composite unique constraint for SPJ number per fiscal year
            $table->unique(['tahun_anggaran_id', 'nomor_spj'], 'uniq_transaksi_tahun_spj');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi_realisasi', function (Blueprint $table) {
            $table->dropUnique('uniq_transaksi_tahun_spj');

            $table->dropForeign(['rekening_belanja_id']);
            $table->dropForeign(['sub_kegiatan_id']);

            $table->foreign('rekening_belanja_id')
                ->references('id')
                ->on('rekening_belanja')
                ->cascadeOnDelete();

            $table->foreign('sub_kegiatan_id')
                ->references('id')
                ->on('sub_kegiatan')
                ->cascadeOnDelete();
        });
    }
};
