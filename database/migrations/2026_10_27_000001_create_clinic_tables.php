<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pasien', function (Blueprint $table) {
            $table->id('id_pasien');
            $table->string('nama_pasien');
            $table->string('no_handphone')->unique();
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin');
            $table->string('pekerjaan')->nullable();
            $table->unsignedSmallInteger('usia');
            $table->text('alamat');
            $table->string('status')->default('aktif');
            $table->timestamps();
        });

        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id('id_rekam_medis');
            $table->foreignId('id_pasien')->unique()->constrained('pasien', 'id_pasien')->cascadeOnDelete();
            $table->string('tekanan_darah')->nullable();
            $table->boolean('penyakit_jantung')->default(false);
            $table->boolean('diabetes')->default(false);
            $table->boolean('hepatitis')->default(false);
            $table->string('penyakit_lainnya')->nullable();
            $table->string('alergi')->nullable();
            $table->timestamps();
        });

        Schema::create('tindakan', function (Blueprint $table) {
            $table->id('id_tindakan');
            $table->string('kategori')->nullable();
            $table->string('nama_tindakan')->unique();
            $table->unsignedBigInteger('harga')->nullable();
            $table->unsignedBigInteger('harga_maks')->nullable();
            $table->timestamps();
        });

        Schema::create('penjadwalan', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->foreignId('id_pasien')->constrained('pasien', 'id_pasien')->cascadeOnDelete();
            $table->foreignId('id_admin')->constrained('admin', 'id_admin');
            $table->foreignId('id_dokter')->constrained('dokter', 'id_dokter');
            $table->date('tanggal_kunjungan');
            $table->time('jam_kunjungan');
            $table->text('keluhan_awal')->nullable();
            $table->string('prioritas')->default('normal');
            $table->string('jenis_tindakan')->nullable();
            $table->string('status_antrian')->default('menunggu');
            $table->timestamps();
            $table->index(['tanggal_kunjungan', 'jam_kunjungan']);
        });

        Schema::create('catatan_kunjungan', function (Blueprint $table) {
            $table->id('id_catatan');
            $table->foreignId('id_rekam_medis')->constrained('rekam_medis', 'id_rekam_medis')->cascadeOnDelete();
            $table->foreignId('id_dokter')->constrained('dokter', 'id_dokter');
            $table->foreignId('id_jadwal')->nullable()->unique()->constrained('penjadwalan', 'id_jadwal')->nullOnDelete();
            $table->date('tanggal_periksa');
            $table->text('anamnesis');
            $table->text('pemeriksaan_objektif');
            $table->json('elemen_gigi');
            $table->text('diagnosa');
            $table->timestamps();
        });

        Schema::create('detail_tindakan', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_catatan')->constrained('catatan_kunjungan', 'id_catatan')->cascadeOnDelete();
            $table->foreignId('id_tindakan')->nullable()->constrained('tindakan', 'id_tindakan')->nullOnDelete();
            $table->string('nama_tindakan');
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('harga')->nullable();
            $table->timestamps();
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->foreignId('id_catatan')->unique()->constrained('catatan_kunjungan', 'id_catatan')->cascadeOnDelete();
            $table->foreignId('id_admin')->constrained('admin', 'id_admin');
            $table->unsignedBigInteger('total_harga');
            $table->string('metode_pembayaran')->nullable();
            $table->date('tanggal_pembayaran')->nullable();
            $table->string('status_pembayaran')->default('belum_bayar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['transaksi', 'detail_tindakan', 'catatan_kunjungan', 'penjadwalan', 'tindakan', 'rekam_medis', 'pasien'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
