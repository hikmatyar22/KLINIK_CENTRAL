<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjadwalan', function (Blueprint $table) {
            $table->index(['id_dokter', 'tanggal_kunjungan', 'jam_kunjungan'], 'idx_jadwal_dokter_tgl_jam');
            $table->index(['id_pasien', 'status_antrian'], 'idx_jadwal_pasien_status');
        });

        Schema::table('transaksi', function (Blueprint $table) {
            $table->index(['status_pembayaran', 'tanggal_pembayaran'], 'idx_transaksi_status_tgl');
        });

        Schema::table('catatan_kunjungan', function (Blueprint $table) {
            $table->index(['tanggal_periksa'], 'idx_catatan_tgl_periksa');
        });
    }

    public function down(): void
    {
        Schema::table('catatan_kunjungan', function (Blueprint $table) {
            $table->dropIndex('idx_catatan_tgl_periksa');
        });

        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropIndex('idx_transaksi_status_tgl');
        });

        Schema::table('penjadwalan', function (Blueprint $table) {
            $table->dropIndex('idx_jadwal_dokter_tgl_jam');
            $table->dropIndex('idx_jadwal_pasien_status');
        });
    }
};
