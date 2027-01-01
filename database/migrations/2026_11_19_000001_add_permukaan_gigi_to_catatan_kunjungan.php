<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('catatan_kunjungan', function (Blueprint $table) {
            $table->json('permukaan_gigi')->nullable()->after('elemen_gigi');
        });
    }

    public function down(): void
    {
        Schema::table('catatan_kunjungan', function (Blueprint $table) {
            $table->dropColumn('permukaan_gigi');
        });
    }
};
