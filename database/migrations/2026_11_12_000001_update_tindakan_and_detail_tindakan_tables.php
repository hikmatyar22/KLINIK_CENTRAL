<?php

use App\Models\Tindakan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tindakan', function (Blueprint $table) {
            if (! Schema::hasColumn('tindakan', 'kategori')) {
                $table->string('kategori')->nullable()->after('id_tindakan');
            }
            if (! Schema::hasColumn('tindakan', 'harga_maks')) {
                $table->unsignedBigInteger('harga_maks')->nullable()->after('harga');
            }
        });

        Schema::table('detail_tindakan', function (Blueprint $table) {
            if (! Schema::hasColumn('detail_tindakan', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('nama_tindakan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('detail_tindakan', function (Blueprint $table) {
            if (Schema::hasColumn('detail_tindakan', 'deskripsi')) {
                $table->dropColumn('deskripsi');
            }
        });

        Schema::table('tindakan', function (Blueprint $table) {
            $cols = array_filter(['kategori', 'harga_maks'], fn ($c) => Schema::hasColumn('tindakan', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};

