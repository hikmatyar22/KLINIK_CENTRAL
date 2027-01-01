<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('catatan_kunjungan', 'tekanan_darah')) {
            Schema::table('catatan_kunjungan', function (Blueprint $table) {
                $table->string('tekanan_darah')->nullable()->after('tanggal_periksa');
            });

            DB::statement('UPDATE catatan_kunjungan SET tekanan_darah = (SELECT tekanan_darah FROM rekam_medis WHERE rekam_medis.id_rekam_medis = catatan_kunjungan.id_rekam_medis) WHERE tekanan_darah IS NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('catatan_kunjungan', 'tekanan_darah')) {
            Schema::table('catatan_kunjungan', function (Blueprint $table) {
                $table->dropColumn('tekanan_darah');
            });
        }
    }
};
